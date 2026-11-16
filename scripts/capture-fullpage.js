import puppeteer from 'puppeteer-core';
import path from 'node:path';
import fs from 'node:fs';

const EDGE_PATH = "C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe";
const OUTPUT_FILE = path.resolve('public', 'homepage-full-screenshot.png');
const ARTIFACT_DIR = "C:\\Users\\TheStarRigel\\.gemini\\antigravity\\brain\\c77fc615-2e53-4789-b795-c2102d8e0107";
const ARTIFACT_FILE = path.join(ARTIFACT_DIR, 'homepage-full-screenshot.png');

async function capture() {
    console.log('Launching browser with puppeteer-core...');
    const browser = await puppeteer.launch({
        executablePath: EDGE_PATH,
        headless: 'new',
        args: ['--no-sandbox', '--disable-setuid-sandbox', '--disable-gpu']
    });

    const page = await browser.newPage();
    await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 1.5 });

    console.log('Navigating to http://127.0.0.1:8000 ...');
    await page.goto('http://127.0.0.1:8000', { waitUntil: 'networkidle2' });

    console.log('Preparing DOM and revealing all animated elements...');
    await page.evaluate(() => {
        document.querySelectorAll('.reveal').forEach(el => el.classList.add('visible'));
        const style = document.createElement('style');
        style.textContent = `
            * {
                transition: none !important;
                animation: none !important;
            }
        `;
        document.head.appendChild(style);
        window.scrollTo(0, document.body.scrollHeight);
    });

    await new Promise(r => setTimeout(r, 1200));

    await page.evaluate(() => {
        window.scrollTo(0, 0);
    });

    await new Promise(r => setTimeout(r, 600));

    console.log('Capturing full page screenshot...');
    await page.screenshot({
        path: OUTPUT_FILE,
        fullPage: true
    });

    fs.copyFileSync(OUTPUT_FILE, ARTIFACT_FILE);
    console.log(`✓ Saved screenshot to ${OUTPUT_FILE}`);
    console.log(`✓ Copied screenshot to ${ARTIFACT_FILE}`);

    await browser.close();
}

capture().catch(err => {
    console.error('Capture error:', err);
    process.exit(1);
});
