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
            'https://xgn.mp.nic.in/csharp/hts/apitesting.htm',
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

        const buttons = await page.locator('button, input[type="button"], input[type="submit"]').evaluateAll(
            (elements) =>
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

        const searchButtonDetails = await page
        .getByRole('button', { name: 'Search' })
        .evaluate((button) => ({
            outerHTML: button.outerHTML,
            onclick: button.getAttribute('onclick'),
            type: button.getAttribute('type'),
            formHTML: button.closest('form')?.outerHTML || null,
        }));

        console.log('\nSEARCH BUTTON DETAILS:');
        console.log(JSON.stringify(searchButtonDetails, null, 2));

        const validateFormSource = await page.evaluate(() => {
        return typeof window.validateForm === 'function'
        ? window.validateForm.toString()
        : 'validateForm function not found';
        });

        console.log('\nVALIDATE FORM SOURCE:');
        console.log(validateFormSource);

        const getDataSource = await page.evaluate(() => {
        return typeof window.getdata === 'function'
                ? window.getdata.toString()
                : 'getdata function not found';
        });

        console.log('\nGETDATA SOURCE:');
        console.log(getDataSource);


        console.log('\nINPUT FIELDS:');
        console.log(JSON.stringify(inputs, null, 2));

        console.log('\nBUTTONS:');
        console.log(JSON.stringify(buttons, null, 2));
    } catch (error) {
        console.error(error.message);
    } finally {
        await browser.close();
    }
})();