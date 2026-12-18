const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');

const playwrightTempDir = path.join(__dirname, 'tmp');

fs.mkdirSync(playwrightTempDir, {
    recursive: true,
});

process.env.TEMP = playwrightTempDir;
process.env.TMP = playwrightTempDir;

async function fetchPariveshStatus(proposalNumber) {
    if (!proposalNumber) {
        return {
            success: false,
            error: 'PARIVESH proposal number is required.',
        };
    }

    let browser;

    try {
        browser = await chromium.launch({
            headless: true,
        });

        const page = await browser.newPage();

        await page.goto(
            'https://cpc.parivesh.nic.in/PV_Search_Proposals.aspx',
            {
                waitUntil: 'domcontentloaded',
                timeout: 60000,
            }
        );

        await page.fill(
            '#ctl00_ContentPlaceHolder1_textbox2',
            proposalNumber
        );

        await Promise.all([
            page.waitForLoadState('networkidle').catch(() => {}),
            page.click('#ctl00_ContentPlaceHolder1_btn'),
        ]);

        await page.waitForTimeout(2000);

        const table = page.locator(
            '#ctl00_ContentPlaceHolder1_gvdetails'
        );

        if (await table.count() === 0) {
            return {
                success: false,
                error: 'PARIVESH result table was not found.',
            };
        }

        const tableText = await table.innerText();

        if (tableText.includes('No Records Found')) {
            return {
                success: false,
                error: 'No PARIVESH proposal record found for the provided proposal number.',
                raw_response: tableText,
            };
        }

        const rows = await table.locator('tr').evaluateAll((elements) =>
            elements.map((row) =>
                Array.from(row.querySelectorAll('th, td'))
                    .map((cell) => cell.innerText.trim())
            )
        );

        if (rows.length < 2 || rows[1].length < 5) {
            return {
                success: false,
                error: 'PARIVESH result format could not be read.',
                raw_response: tableText,
            };
        }

        const record = rows[1];

        return {
            success: true,
            portal_status:
                record[4] || 'Status available on PARIVESH portal',

            portal_remarks: [
                record[1] ? `Proposal No: ${record[1]}` : null,
                record[2] ? `Approval Type: ${record[2]}` : null,
                record[3] ? `Application Type: ${record[3]}` : null,
            ]
                .filter(Boolean)
                .join(' | '),

            raw_response: {
                rows,
            },
        };
    } catch (error) {
        return {
            success: false,
            error: error.message,
        };
    } finally {
        if (browser) {
            await browser.close();
        }
    }
}

module.exports = {
    fetchPariveshStatus,
};

if (require.main === module) {
    const proposalNumber = process.argv[2];

    fetchPariveshStatus(proposalNumber)
        .then((result) => {
            console.log(JSON.stringify(result));

            if (!result.success) {
                process.exitCode = 1;
            }
        })
        .catch((error) => {
            console.log(JSON.stringify({
                success: false,
                error: error.message,
            }));

            process.exitCode = 1;
        });
}