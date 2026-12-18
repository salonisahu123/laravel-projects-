const { chromium } = require('playwright');

(async () => {
    const browser = await chromium.launch({
        headless: false,
    });

    try {
        const page = await browser.newPage();

        await page.goto(
            'https://www.mpseiaa.nic.in/mpseiaa_applicationstatus_Parivesh2_5.html',
            {
                waitUntil: 'domcontentloaded',
                timeout: 60000,
            }
        );

        const tables = await page.locator('table').evaluateAll((elements) =>
            elements.map((table, index) => ({
                index,
                id: table.id,
                className: table.className,
                text: table.innerText.trim().slice(0, 1000),
            }))
        );

        console.log('\nTABLES:');
        console.log(JSON.stringify(tables, null, 2));

        const links = await page.locator('a').evaluateAll((elements) =>
        elements.map((element) => ({
            text: element.innerText.trim(),
            href: element.href,
        }))
        .filter((link) =>
            ['Parivesh 2.0', 'Cases 1-1800', '3001-6000', '6001-9000', '9001-']
                .includes(link.text)
        )
    );

    console.log('\nSTATUS PAGE LINKS:');
    console.log(JSON.stringify(links, null, 2));

    const pageHtml = await page.content();

    const keyword = 'Parivesh 2.0';
    const startIndex = pageHtml.indexOf(keyword);

    console.log('\nPARIVESH 2.0 HTML AREA:');

    if (startIndex === -1) {
        console.log('Keyword not found in page HTML.');
    } else {
        console.log(
            pageHtml.slice(
                Math.max(0, startIndex - 1200),
                startIndex + 1800
            )
        );
    }

    } catch (error) {
        console.error('ERROR:', error.message);
    } finally {
        await browser.close();
    }
})();