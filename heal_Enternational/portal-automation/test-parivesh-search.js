const { chromium } = require('playwright');

(async () => {
    const browser = await chromium.launch({
        headless: false,
    });

    try {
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
            'TEST-PROPOSAL-001'
        );

        page.on('request', (request) => {
        if (
            request.url().includes('PV_Search_Proposals.aspx') &&
            request.method() === 'POST'
        ) {
            console.log('\nPARIVESH POST REQUEST:');
            console.log('URL:', request.url());
            console.log('POST DATA:', request.postData());
        }
    });

        await Promise.all([
            page.waitForLoadState('networkidle').catch(() => {}),
            page.click('#ctl00_ContentPlaceHolder1_btn'),
        ]);

        await page.waitForTimeout(3000);

        console.log('URL AFTER SEARCH:', page.url());

        const pageText = await page.locator('body').innerText();

        console.log('\nPAGE TEXT AFTER SEARCH:\n');
        console.log(pageText);

        const tables = await page.locator('table').evaluateAll((elements) =>
        elements.map((table, index) => ({
            index,
            id: table.id,
            className: table.className,
            text: table.innerText.trim().slice(0, 500),
        }))
    );

    console.log('\nTABLES AFTER SEARCH:');
    console.log(JSON.stringify(tables, null, 2));

    } catch (error) {
        console.error('ERROR:', error.message);
    } finally {
        await browser.close();
    }
})();