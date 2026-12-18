const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');

const artifactDir = path.join(__dirname, 'artifacts');

fs.mkdirSync(artifactDir, {
    recursive: true,
});

function safeFileName(value = '') {
    return String(value)
        .replace(/[^a-zA-Z0-9_-]/g, '_')
        .substring(0, 80);
}

async function saveFailureEvidence(
    page,
    pcbId,
    applicationId,
    reason
) {
    if (!page) {
        return null;
    }

    try {
        const timestamp = new Date()
            .toISOString()
            .replace(/[:.]/g, '-');

        const fileName =
            `mppcb-${safeFileName(pcbId)}-` +
            `${safeFileName(applicationId)}-` +
            `${safeFileName(reason)}-${timestamp}.png`;

        const screenshotPath = path.join(
            artifactDir,
            fileName
        );

        await page.screenshot({
            path: screenshotPath,
            fullPage: true,
        });

        return {
            file_name: fileName,
            relative_path: `artifacts/${fileName}`,
        };
    } catch (screenshotError) {
        return {
            screenshot_error: screenshotError.message,
        };
    }
}

async function fetchMppcbStatus(pcbId, applicationId) {
    if (!pcbId || !applicationId) {
        return {
            success: false,
            error: 'PCB ID and Application ID are required.',
        };
    }

    if (
        !/^\d+$/.test(String(pcbId)) ||
        !/^\d+$/.test(String(applicationId))
    ) {
        return {
            success: false,
            error:
                'MPPCB PCB ID and Application ID must contain numbers only.',
        };
    }

    let browser;
    let page;

    try {
        browser = await chromium.launch({
            headless: true,
        });

        const context = await browser.newContext({
            ignoreHTTPSErrors: false,
        });

        page = await context.newPage();

        await page.goto(
            'https://xgn.mp.nic.in/csharp/hts/apitesting.htm',
            {
                waitUntil: 'domcontentloaded',
                timeout: 60000,
            }
        );

        const responsePromise = page.waitForResponse(
            (response) =>
                response
                    .url()
                    .includes('api_xgn_application_status.ashx') &&
                response.request().method() === 'POST',
            {
                timeout: 60000,
            }
        );

        await page.fill('#pcb_id', String(pcbId));
        await page.fill('#inw_id', String(applicationId));

        await page
            .getByRole('button', { name: 'Search' })
            .click();

        const response = await responsePromise;
        const rawResponse = await response.text();

        let payload;

        try {
            payload = JSON.parse(rawResponse);
        } catch (error) {
            const evidence = await saveFailureEvidence(
                page,
                pcbId,
                applicationId,
                'invalid-json'
            );

            return {
                success: false,
                error:
                    'Invalid JSON response received from MPPCB portal.',
                raw_response: {
                    response_text: rawResponse,
                    evidence,
                },
            };
        }

        if (
            !Array.isArray(payload.data) ||
            payload.data.length === 0
        ) {
            const evidence = await saveFailureEvidence(
                page,
                pcbId,
                applicationId,
                'no-record-found'
            );

            return {
                success: false,
                error:
                    'No MPPCB application record found for the provided PCB ID and Application ID.',
                raw_response: {
                    portal_response: payload,
                    evidence,
                },
            };
        }

        const record = payload.data[0];

        const portalStatus =
            record.statusText ||
            record.inw_status ||
            'Status available on MPPCB portal';

        const portalRemarks = [
            record.ind_nm
                ? `Industry: ${record.ind_nm}`
                : null,
            record.inw_type
                ? `Application Type: ${record.inw_type}`
                : null,
            record.act_app
                ? `Application Category: ${record.act_app}`
                : null,
            record.inw_status
                ? `Current Stage: ${record.inw_status}`
                : null,
            record.at
                ? `Progress: ${record.at}%`
                : null,
            record.inw_dt
                ? `Application Date: ${record.inw_dt}`
                : null,
        ]
            .filter(Boolean)
            .join(' | ');

        return {
            success: true,
            portal_status: portalStatus,
            portal_remarks: portalRemarks,
            raw_response: payload,
        };
    } catch (error) {
        const evidence = await saveFailureEvidence(
            page,
            pcbId,
            applicationId,
            'unexpected-error'
        );

        return {
            success: false,
            error: error.message,
            raw_response: {
                evidence,
            },
        };
    } finally {
        if (browser) {
            await browser.close();
        }
    }
}

module.exports = {
    fetchMppcbStatus,
};

if (require.main === module) {
    const pcbId = process.argv[2];
    const applicationId = process.argv[3];

    fetchMppcbStatus(pcbId, applicationId)
        .then((result) => {
            console.log(
                JSON.stringify(result, null, 2)
            );

            if (!result.success) {
                process.exitCode = 1;
            }
        })
        .catch((error) => {
            console.log(
                JSON.stringify(
                    {
                        success: false,
                        error: error.message,
                    },
                    null,
                    2
                )
            );

            process.exitCode = 1;
        });
}