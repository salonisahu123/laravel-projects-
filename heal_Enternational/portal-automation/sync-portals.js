const axios = require('axios');
const { fetchPariveshStatus } = require('./parivesh-status-fetch');
const { fetchMppcbStatus } = require('./mppcb-status-fetch');
const { fetchMpseiaaStatus } = require('./mpseiaa-status-fetch');

const API_BASE_URL = process.env.HEAL_API_BASE_URL;
const API_TOKEN = process.env.HEAL_PORTAL_SYNC_TOKEN;

if (!API_BASE_URL || !API_TOKEN) {
    console.error(
        'Missing HEAL_API_BASE_URL or HEAL_PORTAL_SYNC_TOKEN'
    );
    process.exit(1);
}

const REQUESTED_PROJECT_ID = String(
    process.env.PROJECT_ID || ''
).trim();

const SYNC_TYPE = REQUESTED_PROJECT_ID
    ? 'on_demand'
    : 'scheduled';

const api = axios.create({
    baseURL: API_BASE_URL,
    timeout: 60000,
    headers: {
        'X-Portal-Sync-Token': API_TOKEN,
        'Content-Type': 'application/json',
    },
});

/**
 * Result API ko retry ke saath call karta hai.
 */
async function sendResult(project, result, maxAttempts = 3) {
    let lastError;

    for (let attempt = 1; attempt <= maxAttempts; attempt++) {
        try {
            await api.post('/internal/portal-sync/result', {
                project_id: project.id,
                success: Boolean(result.success),
                sync_type: SYNC_TYPE,
                portal_name: project.submission_portal,
                portal_status: result.portal_status || null,
                portal_remarks: result.portal_remarks || null,
                raw_response: result.raw_response || null,
                error_message: result.error || null,
            });

            return;
        } catch (error) {
            lastError = error;

            console.error(
                `Project ${project.id} result API attempt ` +
                `${attempt}/${maxAttempts} failed:`,
                error.message
            );

            if (attempt < maxAttempts) {
                await new Promise((resolve) => {
                    setTimeout(resolve, 2000 * attempt);
                });
            }
        }
    }

    throw lastError;
}

/**
 * Project ke portal ke according status fetch karta hai.
 */
async function fetchProjectStatus(project) {
    const portal = String(project.submission_portal || '')
        .trim()
        .toLowerCase();

    if (portal === 'parivesh') {
        return fetchPariveshStatus(
            project.application_id_parivesh
        );
    }

    if (portal === 'mpseiaa') {
        return fetchMpseiaaStatus(
            project.application_id_parivesh
        );
    }

    if (
        portal === 'mppcb xgn' ||
        portal === 'mppcb_xgn' ||
        portal === 'mppcb'
    ) {
        return fetchMppcbStatus(
            project.mppcb_pcb_id,
            project.application_id_mppcb
        );
    }

    return {
        success: false,
        error: `Unsupported portal: ${project.submission_portal}`,
    };
}

/**
 * Ek project ka complete fetch + result submission flow.
 */
async function syncProject(project) {
    let result;

    try {
        result = await fetchProjectStatus(project);
    } catch (error) {
        result = {
            success: false,
            error: error.message || 'Portal status fetch failed.',
        };
    }

    await sendResult(project, result);

    console.log(
        `Project ${project.id}: ` +
        `${result.success ? 'success' : 'failed'}`
    );
}

/**
 * On-demand selected project process karta hai.
 */
async function runOnDemandSync() {
    const response = await api.get(
        '/internal/portal-sync/projects',
        {
            params: {
                project_id: REQUESTED_PROJECT_ID,
                page: 1,
                limit: 1,
            },
        }
    );

    const project = response.data.projects?.[0];

    if (!project) {
        console.log(
            `Project ${REQUESTED_PROJECT_ID} ` +
            'is not eligible or was not found.'
        );

        return;
    }

    console.log(
        `On-demand sync requested for project ` +
        `${REQUESTED_PROJECT_ID}`
    );

    await syncProject(project);
}

/**
 * Scheduled projects ko dynamic batches me process karta hai.
 */
async function runScheduledSync() {
    const batchLimit = 50;
    const parallelLimit = 5;

    let batchNumber = 1;

    while (true) {
        const response = await api.get(
            '/internal/portal-sync/projects',
            {
                params: {
                    page: 1,
                    limit: batchLimit,
                },
            }
        );

        const projects = response.data.projects || [];

        if (projects.length === 0) {
            console.log('No more eligible projects found.');
            break;
        }

        console.log(
            `Processing batch ${batchNumber}: ` +
            `${projects.length} projects`
        );

        for (
            let index = 0;
            index < projects.length;
            index += parallelLimit
        ) {
            const group = projects.slice(
                index,
                index + parallelLimit
            );

            const results = await Promise.allSettled(
                group.map((project) => syncProject(project))
            );

            const failedSubmissions = results.filter(
                (result) => result.status === 'rejected'
            );

            if (failedSubmissions.length > 0) {
                throw new Error(
                    `${failedSubmissions.length} project result ` +
                    'API submissions failed. Scheduled sync stopped ' +
                    'to prevent repeated processing.'
                );
            }
        }

        batchNumber++;
    }
}

async function main() {
    if (REQUESTED_PROJECT_ID) {
        await runOnDemandSync();
        return;
    }

    await runScheduledSync();
}

main().catch((error) => {
    console.error(
        'Portal sync failed:',
        error.response?.data || error.message
    );

    process.exit(1);
});