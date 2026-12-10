export const doorSides = {
    out: 'Наружная сторона',
    in: 'Внутренняя сторона',
};

export const contactFields = {
    name: 'Имя',
    phone: 'Телефон',
    email: 'E-mail',
};

const rubles = new Intl.NumberFormat('ru-RU', {
    style: 'currency',
    currency: 'RUB',
    maximumFractionDigits: 0,
});

export function formatPrice(price) {
    return rubles.format(price);
}
