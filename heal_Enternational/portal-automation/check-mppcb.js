const { chromium } = require('playwright');

(async () => {
    const browser = await chromium.launch({
        headless: false,
        slowMo: 300,
    });

    const page = await browser.newPage();

    await page.goto('https://www.mppcb.mp.gov.in/xgn.aspx', {
        waitUntil: 'domcontentloaded',
        timeout: 60000,
    });

    console.log('MPPCB XGN page opened successfully.');
})();