/**
 * Utilidades de formato compartidas por las pantallas del panel.
 */

export const MONTHS_SHORT = ['ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC'];

export const SPECIES_LABELS = {
    canino: 'Canino',
    felino: 'Felino',
    ave: 'Ave / Exótico',
    otro: 'Otro',
};

export const SPECIES_ICONS = {
    canino: '🐶',
    felino: '🐱',
    ave: '🦜',
    otro: '🐾',
};

export function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    })[char]);
}

/**
 * Convierte fechas de MySQL ("Y-m-d H:i:s") o ISO ("Y-m-d") a Date local.
 * Las fechas sin hora se interpretan a medianoche local para evitar saltos de día.
 */
export function parseDate(value) {
    if (!value) {
        return null;
    }

    const raw = String(value);
    const normalized = /^\d{4}-\d{2}-\d{2}$/.test(raw)
        ? `${raw}T00:00:00`
        : raw.replace(' ', 'T');

    const parsed = new Date(normalized);
    return Number.isNaN(parsed.getTime()) ? null : parsed;
}

export function formatLongDate(value) {
    const date = parseDate(value);
    return date
        ? date.toLocaleDateString('es-VE', { day: 'numeric', month: 'short', year: 'numeric' })
        : '—';
}

export function formatTime(value) {
    const date = parseDate(value);
    return date
        ? date.toLocaleTimeString('es-VE', { hour: '2-digit', minute: '2-digit', hour12: false })
        : '—';
}

export function ageLabel(birthDate) {
    const birth = parseDate(birthDate);

    if (!birth) {
        return 'Edad no registrada';
    }

    const now = new Date();
    let months = (now.getFullYear() - birth.getFullYear()) * 12 + (now.getMonth() - birth.getMonth());

    if (now.getDate() < birth.getDate()) {
        months -= 1;
    }

    if (months < 1) {
        return 'Menos de 1 mes';
    }

    const years = Math.floor(months / 12);
    const rest = months % 12;

    if (years > 0) {
        return `${years} ${years === 1 ? 'año' : 'años'}${rest > 0 ? ` y ${rest} mes${rest === 1 ? '' : 'es'}` : ''}`;
    }

    return `${months} ${months === 1 ? 'mes' : 'meses'}`;
}

export function todayISO() {
    const now = new Date();
    const offset = now.getTimezoneOffset();
    return new Date(now.getTime() - offset * 60000).toISOString().slice(0, 10);
}

export function tomorrowISO() {
    const date = new Date();
    date.setDate(date.getDate() + 1);
    const offset = date.getTimezoneOffset();
    return new Date(date.getTime() - offset * 60000).toISOString().slice(0, 10);
}
