export function renderAsciiChart(values) {
    return values
        .map((value, index) => `#${index + 1} ${'*'.repeat(Math.max(1, Math.floor(value / 3)))} ${value}`)
        .join('\n');
}
