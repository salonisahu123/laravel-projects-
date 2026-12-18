<?php

namespace App\Services;

use App\Models\Project;
use App\Models\PortalCredential;
use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Process\Process as SymfonyProcess;

class PortalStatusService
{
    public function validateProjectForSync(Project $project): array
    {
        if (in_array($project->status, ['completed', 'rejected'])) {
            return [
                'status' => false,
                'message' => 'Completed or rejected projects cannot be synced.',
            ];
        }

        if ($project->stage_id < 5) {
            return [
                'status' => false,
                'message' => 'Project must reach Stage 5 before portal status sync.',
            ];
        }

        $rawPortal = strtolower(trim((string) $project->submission_portal));

            if (empty($rawPortal)) {
                return [
                    'status' => false,
                    'message' => 'Submission portal is missing.',
                ];
            }

            $portalName = match ($rawPortal) {
                'parivesh', 'parivesh / moefcc' => 'parivesh',
                'mpseiaa', 'mpseiaa portal' => 'mpseiaa',
                'mppcb xgn', 'mppcb-xgn', 'mppcb_xgn' => 'mppcb_xgn',
                default => 'other_state_pcb',
            };

        $automatedPortals = [
            'parivesh',
            'mpseiaa',
            'mppcb_xgn',
        ];

        if (!in_array($portalName, $automatedPortals, true)) {
            return [
                'status' => false,
                'message' => 'This portal supports manual status updates only.',
            ];
        }

        $applicationId = in_array($portalName, ['parivesh', 'mpseiaa'], true)
            ? $project->application_id_parivesh
            : $project->application_id_mppcb;

        if (!$applicationId) {
            return [
                'status' => false,
                'message' => 'Application ID is required before portal status sync.',
            ];
        }

        if (
            $portalName === 'mppcb_xgn' &&
            empty($project->mppcb_pcb_id)
        ) {
            return [
                'status' => false,
                'message' => 'MPPCB PCB ID is required before portal status sync.',
            ];
        }

   $credential = null;

            return [
            'status' => true,
            'message' => 'Project is ready for portal sync.',
            'portal_name' => $portalName,
            'application_id' => $applicationId,
            'pcb_id' => $project->mppcb_pcb_id,
            'credential' => $credential,
        ];
    }

    public function fetchMppcbStatus(Project $project): array
{
    $validation = $this->validateProjectForSync($project);

    if (!$validation['status']) {
        return $validation;
    }

    if ($validation['portal_name'] !== 'mppcb_xgn') {
        return [
            'status' => false,
            'message' => 'Sync adapter is not configured for this portal yet.',
        ];
    }

    $scriptPath = base_path('portal-automation/mppcb-status-fetch.js');

    $process = new SymfonyProcess([
        'node',
        $scriptPath,
        $validation['pcb_id'],
        $validation['application_id'],
    ]);

    $process->setTimeout(90);
    $process->run();

    $rawOutput = trim($process->getOutput());
    $result = json_decode($rawOutput, true);

    if (
        !$process->isSuccessful() ||
        !is_array($result) ||
        empty($result['success'])
    ) {
        return [
            'status' => false,
            'message' => $result['error']
                ?? trim($process->getErrorOutput())
                ?? 'MPPCB portal sync failed.',
            'raw_response' => $rawOutput,
        ];
    }

    return [
        'status' => true,
        'message' => 'MPPCB portal status fetched successfully.',
        'portal_status' => $result['portal_status'] ?? null,
        'portal_remarks' => $result['portal_remarks'] ?? null,
        'raw_response' => $result['raw_response'] ?? $rawOutput,
        'portal_name' => $validation['portal_name'],
    ];
}

public function fetchPariveshStatus(Project $project): array
{
    $validation = $this->validateProjectForSync($project);

    if (!$validation['status']) {
        return $validation;
    }

    if ($validation['portal_name'] !== 'parivesh') {
        return [
            'status' => false,
            'message' => 'PARIVESH sync is not applicable for this project.',
        ];
    }

    $searchUrl = 'https://cpc.parivesh.nic.in/PV_Search_Proposals.aspx';

    try {
        $cookieJar = new CookieJar();

        $client = Http::withoutVerifying()
            ->timeout(60)
            ->retry(2, 1000)
            ->withOptions([
                'cookies' => $cookieJar,
            ])
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0',
            ]);

        $initialResponse = $client->get($searchUrl);

        if (!$initialResponse->successful()) {
            return [
                'status' => false,
                'message' => 'Unable to open PARIVESH proposal search page.',
            ];
        }

        $dom = new \DOMDocument();

        libxml_use_internal_errors(true);
        $dom->loadHTML($initialResponse->body());
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);

        $formData = [];

        $inputs = $xpath->query('//form//input[@name]');

        foreach ($inputs as $input) {
            $name = $input->getAttribute('name');

            if (!$name) {
                continue;
            }

            $formData[$name] = $input->getAttribute('value');
        }

        $formData['ctl00$ContentPlaceHolder1$textbox2']
            = $validation['application_id'];

        $formData['ctl00$ContentPlaceHolder1$btn'] = 'Search';

        $searchResponse = $client
            ->asForm()
            ->post($searchUrl, $formData);

        if (!$searchResponse->successful()) {
            return [
                'status' => false,
                'message' => 'PARIVESH proposal search request failed.',
            ];
        }

        $resultDom = new \DOMDocument();

        libxml_use_internal_errors(true);
        $resultDom->loadHTML($searchResponse->body());
        libxml_clear_errors();

        $resultXpath = new \DOMXPath($resultDom);

        $table = $resultXpath->query(
            '//table[@id="ctl00_ContentPlaceHolder1_gvdetails"]'
        )->item(0);

        if (!$table) {
            return [
                'status' => false,
                'message' => 'PARIVESH result table could not be found.',
            ];
        }

        $tableText = trim(
            preg_replace('/\s+/', ' ', $table->textContent)
        );

        if (str_contains($tableText, 'No Records Found')) {
            return [
                'status' => false,
                'message' => 'No PARIVESH proposal record found for the provided proposal number.',
                'raw_response' => $tableText,
            ];
        }

        $rows = $resultXpath->query(
            '//table[@id="ctl00_ContentPlaceHolder1_gvdetails"]//tr'
        );

        foreach ($rows as $row) {
            $cells = [];

            foreach ($resultXpath->query('./td', $row) as $cell) {
                $cells[] = trim(
                    preg_replace('/\s+/', ' ', $cell->textContent)
                );
            }

            if (count($cells) < 5) {
                continue;
            }

            return [
                'status' => true,
                'message' => 'PARIVESH portal status fetched successfully.',
                'portal_status' => $cells[4] ?? 'Status available on PARIVESH portal',
                'portal_remarks' => collect([
                    !empty($cells[1]) ? 'Proposal No: ' . $cells[1] : null,
                    !empty($cells[2]) ? 'Approval Type: ' . $cells[2] : null,
                    !empty($cells[3]) ? 'Application Type: ' . $cells[3] : null,
                ])->filter()->implode(' | '),
                'raw_response' => json_encode([
                    'proposal_number' => $cells[1] ?? null,
                    'approval_type' => $cells[2] ?? null,
                    'application_type' => $cells[3] ?? null,
                    'current_status' => $cells[4] ?? null,
                ]),
                'portal_name' => 'parivesh',
            ];
        }

        return [
            'status' => false,
            'message' => 'PARIVESH result format could not be read.',
            'raw_response' => $tableText,
        ];

    } catch (\Throwable $exception) {
        return [
            'status' => false,
            'message' => 'PARIVESH portal request failed: ' . $exception->getMessage(),
        ];
    }
}

public function fetchMpseiaaStatus(Project $project): array
{
    $validation = $this->validateProjectForSync($project);

    if (!$validation['status']) {
        return $validation;
    }

    if ($validation['portal_name'] !== 'mpseiaa') {
        return [
            'status' => false,
            'message' => 'MPSEIAA sync is not applicable for this project.',
        ];
    }

    $statusPages = [
        'https://www.mpseiaa.nic.in/mpseiaa_applicationstatus_Parivesh2_1.html',
        'https://www.mpseiaa.nic.in/mpseiaa_applicationstatus_Parivesh2_2.html',
        'https://www.mpseiaa.nic.in/mpseiaa_applicationstatus_Parivesh2_3.html',
        'https://www.mpseiaa.nic.in/mpseiaa_applicationstatus_Parivesh2_4.html',
        'https://www.mpseiaa.nic.in/mpseiaa_applicationstatus_Parivesh2_5.html',
        'https://www.mpseiaa.nic.in/mpseiaa_applicationstatus_Parivesh2_6.html',
    ];

    $applicationId = strtolower(
        preg_replace('/\s+/', '', $validation['application_id'])
    );

    try {
        foreach ($statusPages as $statusPage) {
            $response = Http::timeout(60)
                ->retry(2, 1000)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0',
                ])
                ->get($statusPage);

            if (!$response->successful()) {
                continue;
            }

            $dom = new \DOMDocument();

            libxml_use_internal_errors(true);
            $dom->loadHTML($response->body());
            libxml_clear_errors();

            $xpath = new \DOMXPath($dom);

            $rows = $xpath->query(
                '//table[contains(concat(" ", normalize-space(@class), " "), " text1o ")]//tr'
            );

            foreach ($rows as $row) {
                $cells = [];

                foreach ($xpath->query('./td|./th', $row) as $cell) {
                    $cells[] = trim(
                        preg_replace('/\s+/', ' ', $cell->textContent)
                    );
                }

                if (count($cells) < 5) {
                    continue;
                }

                $rowText = strtolower(
                    preg_replace('/\s+/', '', implode(' ', $cells))
                );

                if (!str_contains($rowText, $applicationId)) {
                    continue;
                }

                return [
                    'status' => true,
                    'message' => 'MPSEIAA portal status fetched successfully.',
                    'portal_status' => $cells[6] ?? 'Status available on MPSEIAA portal',
                    'portal_remarks' => collect([
                        !empty($cells[1]) ? 'Case No: ' . $cells[1] : null,
                        !empty($cells[2]) ? 'Project: ' . $cells[2] : null,
                        !empty($cells[3]) ? 'Activity: ' . $cells[3] : null,
                        !empty($cells[4]) ? 'Received: ' . $cells[4] : null,
                        !empty($cells[7]) ? 'Compliance: ' . $cells[7] : null,
                    ])->filter()->implode(' | '),
                    'raw_response' => json_encode([
                        'source_page' => $statusPage,
                        'row' => $cells,
                    ]),
                    'portal_name' => 'mpseiaa',
                ];
            }
        }

        return [
            'status' => false,
            'message' => 'No MPSEIAA record found for the provided application ID.',
        ];

    } catch (\Throwable $exception) {
        return [
            'status' => false,
            'message' => 'MPSEIAA portal request failed: ' . $exception->getMessage(),
        ];
    }
}

public function fetchPortalStatus(Project $project): array
{
    $validation = $this->validateProjectForSync($project);

    if (!$validation['status']) {
        return $validation;
    }

    return match ($validation['portal_name']) {
        'mppcb_xgn' => $this->fetchMppcbStatus($project),
        'parivesh' => $this->fetchPariveshStatus($project),
        'mpseiaa' => $this->fetchMpseiaaStatus($project),
        default => [
            'status' => false,
            'message' => 'Automatic sync is not configured for this portal yet.',
        ],
    };
}


}