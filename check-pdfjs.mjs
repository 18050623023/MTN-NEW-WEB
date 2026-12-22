import fs from 'node:fs';
import * as pdfjs from 'pdfjs-dist/legacy/build/pdf.min.mjs';

for (const f of fs.readdirSync('storage/app/pdf-lama')) {
    const path = 'storage/app/pdf-lama/'.concat(f);
    const data = new Uint8Array(fs.readFileSync(path));
    try {
        const doc = await pdfjs.getDocument({ data, isEvalSupported: false }).promise;
        console.log(f, doc.numPages);
    } catch (error) {
        console.log('FAIL', f, error.message);
    }
}
