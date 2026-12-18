const { chromium } = require('playwright');

(async () => {
    const browser = await chromium.launch({
        headless: false,
    });

    try {
        const context = await browser.newContext({
            ignoreHTTPSErrors: false,
        });

        const page = await context.newPage();

        await page.goto(
            'https://cpc.parivesh.nic.in/PV_Search_Proposals.aspx',
            {
                waitUntil: 'domcontentloaded',
                timeout: 60000,
            }
        );

        const inputs = await page.locator('input').evaluateAll((elements) =>
            elements.map((element, index) => ({
                index,
                type: element.type,
                id: element.id,
                name: element.name,
                placeholder: element.placeholder,
                value: element.value,
                className: element.className,
            }))
        );

        const textareas = await page.locator('textarea').evaluateAll((elements) =>
            elements.map((element, index) => ({
                index,
                id: element.id,
                name: element.name,
                placeholder: element.placeholder,
                className: element.className,
            }))
        );

        const buttons = await page
            .locator('button, input[type="button"], input[type="submit"]')
            .evaluateAll((elements) =>
                elements.map((element, index) => ({
                    index,
                    tag: element.tagName,
                    id: element.id,
                    name: element.name,
                    value: element.value,
                    text: element.innerText,
                    className: element.className,
                }))
            );

        console.log('\nINPUT FIELDS:');
        console.log(JSON.stringify(inputs, null, 2));

        console.log('\nTEXTAREAS:');
        console.log(JSON.stringify(textareas, null, 2));

        console.log('\nBUTTONS:');
        console.log(JSON.stringify(buttons, null, 2));

    } catch (error) {
        console.error(error.message);
    } finally {
        await browser.close();
    }
})();