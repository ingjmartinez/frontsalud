const normalize = (value) => String(value ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase();
const collator = new Intl.Collator('es', { numeric: true, sensitivity: 'base' });

export function buildTablePage(rows, columns, { search = '', sortKey = null, direction = 'asc', page = 1, perPage = 5 } = {}) {
    const query = normalize(search.trim());
    const filtered = rows.filter(row => !query || columns.some(column => normalize(row[column.key]).includes(query)));

    if (sortKey && columns.some(column => column.key === sortKey)) {
        filtered.sort((left, right) => collator.compare(String(left[sortKey] ?? ''), String(right[sortKey] ?? '')) * (direction === 'desc' ? -1 : 1));
    }

    const pageSize = Math.max(1, Math.floor(Number(perPage)) || 5);
    const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
    const currentPage = Math.min(Math.max(1, Math.floor(Number(page)) || 1), totalPages);
    const offset = (currentPage - 1) * pageSize;

    return { rows: filtered.slice(offset, offset + pageSize), total: filtered.length, totalPages, currentPage, from: filtered.length ? offset + 1 : 0, to: Math.min(offset + pageSize, filtered.length) };
}
