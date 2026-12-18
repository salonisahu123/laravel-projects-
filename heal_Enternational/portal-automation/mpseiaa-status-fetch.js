const axios = require('axios');
const https = require('https');

const statusPages = [
    'https://www.mpseiaa.nic.in/mpseiaa_applicationstatus_Parivesh2_1.html',
    'https://www.mpseiaa.nic.in/mpseiaa_applicationstatus_Parivesh2_2.html',
    'https://www.mpseiaa.nic.in/mpseiaa_applicationstatus_Parivesh2_3.html',
    'https://www.mpseiaa.nic.in/mpseiaa_applicationstatus_Parivesh2_4.html',
    'https://www.mpseiaa.nic.in/mpseiaa_applicationstatus_Parivesh2_5.html',
    'https://www.mpseiaa.nic.in/mpseiaa_applicationstatus_Parivesh2_6.html',
];

const httpsAgent = new https.Agent({
    rejectUnauthorized: false,
});

const REQUEST_TIMEOUT_MS = 30000;
const MAX_RETRIES = 2;
const RETRY_DELAY_MS = 3000;

function sleep(milliseconds) {
    return new Promise((resolve) => {
        setTimeout(resolve, milliseconds);
    });
}

function cleanText(value = '') {
    return String(value)
        .replace(/<br\s*\/?>/gi, ' ')
        .replace(/&nbsp;/gi, ' ')
        .replace(/<[^>]*>/g, ' ')
        .replace(/\s+/g, ' ')
        .trim();
}

function getTableRows(html) {
    const rows = [];

    const rowMatches = String(html).matchAll(
        /<tr[^>]*>([\s\S]*?)<\/tr>/gi
    );

    for (const rowMatch of rowMatches) {
        const cellMatches = [
            ...rowMatch[1].matchAll(
                /<t[dh][^>]*>([\s\S]*?)<\/t[dh]>/gi
            ),
        ];

        const cells = cellMatches.map((cell) =>
            cleanText(cell[1])
        );

        if (cells.length >= 5) {
            rows.push(cells);
        }
    }

    return rows;
}

async function requestStatusPage(statusPage) {
    let lastError = null;

    for (let attempt = 1; attempt <= MAX_RETRIES; attempt++) {
        try {
            const response = await axios.get(statusPage, {
                headers: {
                    'User-Agent':
                        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) ' +
                        'AppleWebKit/537.36 (KHTML, like Gecko) ' +
                        'Chrome/120.0.0.0 Safari/537.36',
                    Accept:
                        'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                },
                httpsAgent,
                timeout: REQUEST_TIMEOUT_MS,
                responseType: 'text',
                maxRedirects: 5,
            });

            return {
                success: true,
                html: response.data,
                attempt,
            };
        } catch (error) {
            lastError = {
                attempt,
                message: error.message,
                code: error.code || null,
            };

            if (attempt < MAX_RETRIES) {
                await sleep(RETRY_DELAY_MS);
            }
        }
    }

    return {
        success: false,
        error: lastError,
    };
}

async function fetchMpseiaaStatus(applicationId) {
    if (!applicationId) {
        return {
            success: false,
            error: 'MPSEIAA application ID is required.',
        };
    }

    try {
        const normalizedApplicationId = String(applicationId)
            .toLowerCase()
            .replace(/\s+/g, '');

        const failedPages = [];
        let successfulPageRequestCount = 0;

        for (const statusPage of statusPages) {
            const pageResult = await requestStatusPage(statusPage);

            if (!pageResult.success) {
                failedPages.push({
                    page: statusPage,
                    error: pageResult.error,
                });

                continue;
            }

            successfulPageRequestCount++;

            const rows = getTableRows(pageResult.html);

            const matchedRow = rows.find((row) => {
                const rowText = row
                    .join(' ')
                    .toLowerCase()
                    .replace(/\s+/g, '');

                return rowText.includes(normalizedApplicationId);
            });

            if (!matchedRow) {
                continue;
            }

            return {
                success: true,
                portal_status:
                    matchedRow[6] ||
                    'Status available on MPSEIAA portal',

                portal_remarks: [
                    matchedRow[1]
                        ? `Case No: ${matchedRow[1]}`
                        : null,
                    matchedRow[2]
                        ? `Project: ${matchedRow[2]}`
                        : null,
                    matchedRow[3]
                        ? `Activity: ${matchedRow[3]}`
                        : null,
                    matchedRow[4]
                        ? `Received: ${matchedRow[4]}`
                        : null,
                    matchedRow[7]
                        ? `Compliance: ${matchedRow[7]}`
                        : null,
                ]
                    .filter(Boolean)
                    .join(' | '),

                raw_response: {
                    source_page: statusPage,
                    request_attempt: pageResult.attempt,
                    row: matchedRow,
                },
            };
        }

        if (successfulPageRequestCount === 0) {
            return {
                success: false,
                error:
                    'MPSEIAA portal could not be reached after retry attempts.',
                raw_response: {
                    retry_count_per_page: MAX_RETRIES,
                    request_timeout_ms: REQUEST_TIMEOUT_MS,
                    failed_pages: failedPages,
                },
            };
        }

        return {
            success: false,
            error:
                'No MPSEIAA record found for the provided application ID.',
            raw_response: {
                pages_checked: statusPages.length,
                pages_reached: successfulPageRequestCount,
                failed_pages: failedPages,
            },
        };
    } catch (error) {
        return {
            success: false,
            error: error.message,
            raw_response: {
                error_code: error.code || null,
            },
        };
    }
}

// Direct CMD testing
if (require.main === module) {
    const applicationId = process.argv[2];

    fetchMpseiaaStatus(applicationId)
        .then((result) => {
            console.log(JSON.stringify(result, null, 2));

            if (!result.success) {
                process.exitCode = 1;
            }
        })
        .catch((error) => {
            console.error(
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

// sync-portals.js ke liye export
module.exports = {
    fetchMpseiaaStatus,
};