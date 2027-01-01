import {
    Chart,
    BarController,
    BarElement,
    CategoryScale,
    LinearScale,
    Tooltip,
} from "chart.js";

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip);

(() => {
    const root = document.documentElement;
    const $ = (id) => document.getElementById(id);

    const chartCanvas = $("attendanceChart");
    if (!chartCanvas) return;

    const readColors = () => {
        const styles = getComputedStyle(root);
        const accent = styles.getPropertyValue("--accent").trim() || "#65a30d";
        const muted =
            styles.getPropertyValue("--text-muted").trim() || "#71717a";
        const border = styles.getPropertyValue("--border").trim() || "#e4e4e7";
        const surface =
            styles.getPropertyValue("--surface").trim() || "#ffffff";
        const text = styles.getPropertyValue("--text").trim() || "#18181b";

        return { accent, muted, border, surface, text };
    };

    // Ambil data dari atribut data di view.
    const dataLabels = chartCanvas.dataset.labels
        ? JSON.parse(chartCanvas.dataset.labels)
        : [];
    const dataValues = chartCanvas.dataset.values
        ? JSON.parse(chartCanvas.dataset.values)
        : [];

    const colors = readColors();

    const chart = new Chart(chartCanvas, {
        type: "bar",
        data: {
            labels: dataLabels,
            datasets: [
                {
                    label: "Kehadiran",
                    data: dataValues,
                    backgroundColor: colors.accent,
                    hoverBackgroundColor: colors.accent,
                    barPercentage: 0.7,
                    categoryPercentage: 0.8,
                    // Referensi Chart.js "Bar Chart Border Radius": sudut atas membulat,
                    // sisi bawah tetap rata menempel ke sumbu X.
                    borderRadius: 999,
                    borderSkipped: false,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: window.matchMedia("(prefers-reduced-motion: reduce)")
                    .matches
                    ? 0
                    : 600,
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { color: colors.border },
                    ticks: { color: colors.muted },
                },
                y: {
                    beginAtZero: true,
                    suggestedMax: 100,
                    grid: { color: colors.border, drawTicks: false },
                    border: { display: false },
                    ticks: { color: colors.muted, padding: 8 },
                },
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    displayColors: false,
                    backgroundColor: colors.text,
                    titleColor: colors.surface,
                    bodyColor: colors.surface,
                    padding: 10,
                    cornerRadius: 8,
                },
            },
        },
    });

    document.addEventListener("app:theme-change", () => {
        const next = readColors();
        const { scales, plugins } = chart.options;

        chart.data.datasets[0].backgroundColor = next.accent;
        chart.data.datasets[0].hoverBackgroundColor = next.accent;
        scales.x.border.color = next.border;
        scales.x.ticks.color = next.muted;
        scales.y.grid.color = next.border;
        scales.y.ticks.color = next.muted;
        plugins.tooltip.backgroundColor = next.text;
        plugins.tooltip.titleColor = next.surface;
        plugins.tooltip.bodyColor = next.surface;
        chart.update("none");
    });
})();
