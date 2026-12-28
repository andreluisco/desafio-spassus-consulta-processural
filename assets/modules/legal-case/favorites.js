const COOKIE = 'favoritos';
const ONE_YEAR = 60 * 60 * 24 * 365;

/**
 * Case numbers saved in this browser
 */
export function favorites() {
    const cookie = document.cookie
        .split('; ')
        .find((item) => item.startsWith(`${COOKIE}=`));

    const value = cookie?.slice(COOKIE.length + 1);

    return value ? value.split('_') : [];
}

/**
 * Adds the case, or removes it if already there
 */
export function toggleFavorite(number) {
    const saved = favorites();

    const numbers = saved.includes(number)
        ? saved.filter((item) => item !== number)
        : [...saved, number];

    document.cookie = [
        `${COOKIE}=${numbers.join('_')}`,
        'path=/',
        `max-age=${ONE_YEAR}`,
        'samesite=lax',
    ].join('; ');
}
