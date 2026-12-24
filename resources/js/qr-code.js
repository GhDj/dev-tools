import qrcode from 'qrcode-generator';

// Phones read QR byte data as UTF-8. The library default keeps only the low
// byte of each character, which corrupts accents, Arabic and emoji.
const encoder = new TextEncoder();
qrcode.stringToBytes = (text) => Array.from(encoder.encode(text));

/**
 * Build a QR code of the smallest size that fits the text.
 * Throws when the text does not fit in the largest one.
 */
window.createQrCode = (text, errorCorrection) => {
    const qr = qrcode(0, errorCorrection);
    qr.addData(text);
    qr.make();
    return qr;
};
