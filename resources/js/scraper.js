const puppeteer = require('puppeteer-extra');
const StealthPlugin = require('puppeteer-extra-plugin-stealth');

// Use stealth plugin to avoid detection
puppeteer.use(StealthPlugin());

async function scrape(url, options = {}) {
    const {
        timeout = 30000,
        proxy = null,
        proxyAuth = null,
        headers = {},
        userAgent = null,
        screenshot = false,
        pdf = false,
        screenshotPath = null,
        pdfPath = null,
        waitUntil = 'networkidle2',
        headless = true,
    } = options;

    const browserArgs = [
        '--no-sandbox',
        '--disable-setuid-sandbox',
        '--disable-dev-shm-usage',
        '--disable-accelerated-2d-canvas',
        '--disable-gpu',
    ];

    const launchOptions = {
        headless: headless,
        args: browserArgs,
    };

    if (proxy) {
        launchOptions.args.push(`--proxy-server=${proxy}`);
    }

    let browser;
    let page;

    try {
        browser = await puppeteer.launch(launchOptions);
        page = await browser.newPage();

        // Set timeout
        page.setDefaultTimeout(timeout);

        // Set user agent
        if (userAgent) {
            await page.setUserAgent(userAgent);
        }

        // Set extra headers
        if (Object.keys(headers).length > 0) {
            await page.setExtraHTTPHeaders(headers);
        }

        // Authenticate proxy if needed
        if (proxyAuth) {
            await page.authenticate({
                username: proxyAuth.username,
                password: proxyAuth.password,
            });
        }

        // Navigate to URL
        await page.goto(url, {
            waitUntil: waitUntil,
            timeout: timeout,
        });

        // Wait a bit for dynamic content
        await page.waitForTimeout(1000);

        // Get HTML content
        const html = await page.content();

        // Get page title
        const title = await page.title();

        // Get page URL (after redirects)
        const finalUrl = page.url();

        // Get status code
        const response = page.mainFrame().response();
        const statusCode = response ? response.status() : 200;

        const result = {
            html: html,
            title: title,
            url: finalUrl,
            statusCode: statusCode,
        };

        // Take screenshot if requested
        if (screenshot) {
            const screenshotBuffer = await page.screenshot({
                fullPage: screenshotPath ? true : false,
                path: screenshotPath || null,
            });
            if (!screenshotPath) {
                result.screenshot = screenshotBuffer.toString('base64');
            } else {
                result.screenshotPath = screenshotPath;
            }
        }

        // Generate PDF if requested
        if (pdf) {
            const pdfBuffer = await page.pdf({
                path: pdfPath || null,
                format: 'A4',
            });
            if (!pdfPath) {
                result.pdf = pdfBuffer.toString('base64');
            } else {
                result.pdfPath = pdfPath;
            }
        }

        await browser.close();

        // Return result as JSON
        console.log(JSON.stringify(result));
    } catch (error) {
        if (browser) {
            await browser.close();
        }
        console.error(JSON.stringify({
            error: error.message,
            stack: error.stack,
        }));
        process.exit(1);
    }
}

// Get arguments from command line
const url = process.argv[2];
const optionsJson = process.argv[3] || '{}';
const options = JSON.parse(optionsJson);

// Run scraper
scrape(url, options).catch((error) => {
    console.error(JSON.stringify({
        error: error.message,
        stack: error.stack,
    }));
    process.exit(1);
});

