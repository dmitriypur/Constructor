import pdfMake from 'pdfmake/build/pdfmake';
import fonts from 'pdfmake/build/vfs_fonts';
import { contactFields, doorSides, formatPrice } from './configuration';

async function loadPhoto(url) {
    const response = await fetch(url);
    if (!response.ok) throw new Error('Could not load the door image.');

    const blob = await response.blob();
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = () => resolve(reader.result);
        reader.onerror = () => reject(reader.error);
        reader.readAsDataURL(blob);
    });
}

function createPdf(content) {
    pdfMake.addVirtualFileSystem(fonts);
    const stream = pdfMake.createPdf({ content, defaultStyle: { fontSize: 10 } }).getStream();
    return new Promise((resolve, reject) => {
        const chunks = [];
        stream.on('data', chunk => chunks.push(chunk));
        stream.on('error', reject);
        stream.on('end', () => resolve(new Blob(chunks, { type: 'application/pdf' })));
        stream.end();
    });
}

export async function downloadConfiguration({ contacts, items, total, photos }) {
    const columns = await Promise.all(Object.entries(doorSides).map(async ([side, label]) => ({
        alignment: 'center',
        stack: [
            { image: await loadPhoto(photos[side].url), fit: [210, 305] },
            { text: label, margin: [0, 6, 0, 0] },
        ],
    })));
    const rows = items.map(item => [
        { stack: [{ text: item.category, color: '#525252' }, { text: item.title }] },
        { text: formatPrice(item.price), alignment: 'right', noWrap: true },
    ]);

    const pdf = await createPdf([
        { text: 'Комплектация двери', fontSize: 20, bold: true, margin: [0, 0, 0, 12] },
        { text: 'Контакты', bold: true, margin: [0, 0, 0, 4] },
        ...Object.entries(contactFields).map(([field, label]) => ({
            text: [{ text: label + '  ', bold: true }, contacts[field]],
        })),
        {
            layout: 'lightHorizontalLines',
            margin: [0, 12, 0, 10],
            table: {
                headerRows: 1,
                dontBreakRows: true,
                widths: ['*', 'auto'],
                body: [
                    [{ text: 'Позиция', bold: true }, { text: 'Цена', bold: true, alignment: 'right' }],
                    ...rows,
                    [{ text: 'Итого', bold: true }, { text: formatPrice(total), bold: true, alignment: 'right' }],
                ],
            },
        },
        { columns, unbreakable: true, columnGap: 12 },
    ]);

    const url = URL.createObjectURL(pdf);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'door-configuration.pdf';
    document.body.append(link);
    link.click();
    link.remove();
    window.setTimeout(() => URL.revokeObjectURL(url), 30_000);
}
