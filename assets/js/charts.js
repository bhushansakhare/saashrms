/**
 * HRMS Charts - Canvas-based chart library
 */
var HRMSCharts = (function() {
    'use strict';

    var colors = ['#4F46E5','#10B981','#F59E0B','#EF4444','#3B82F6','#7C3AED','#EC4899','#06B6D4','#84CC16','#F97316'];

    function getCanvas(canvasId) {
        var canvas = document.getElementById(canvasId);
        if (!canvas) return null;
        canvas.width = canvas.parentElement.offsetWidth || 600;
        canvas.height = canvas.parentElement.offsetHeight || 300;
        return canvas;
    }

    function createBarChart(canvasId, labels, data, customColors) {
        var canvas = getCanvas(canvasId);
        if (!canvas) return;
        var ctx = canvas.getContext('2d');
        var w = canvas.width, h = canvas.height;
        var padding = { top: 20, right: 20, bottom: 60, left: 60 };
        var chartW = w - padding.left - padding.right;
        var chartH = h - padding.top - padding.bottom;
        var max = Math.max.apply(null, data) * 1.1 || 10;
        var barWidth = (chartW / data.length) * 0.6;
        var gap = (chartW / data.length) * 0.4;
        var cols = customColors || colors;

        ctx.clearRect(0, 0, w, h);

        // Grid lines
        ctx.strokeStyle = '#E5E7EB'; ctx.lineWidth = 1;
        for (var i = 0; i <= 5; i++) {
            var y = padding.top + chartH - (chartH / 5) * i;
            ctx.beginPath(); ctx.moveTo(padding.left, y); ctx.lineTo(w - padding.right, y); ctx.stroke();
            ctx.fillStyle = '#6B7280'; ctx.font = '11px Inter,sans-serif'; ctx.textAlign = 'right';
            ctx.fillText(Math.round(max / 5 * i), padding.left - 8, y + 4);
        }

        // Bars
        data.forEach(function(val, idx) {
            var x = padding.left + idx * (barWidth + gap) + gap / 2;
            var barH = (val / max) * chartH;
            var y = padding.top + chartH - barH;
            ctx.fillStyle = cols[idx % cols.length];
            ctx.beginPath();
            ctx.roundRect ? ctx.roundRect(x, y, barWidth, barH, [4, 4, 0, 0]) : ctx.rect(x, y, barWidth, barH);
            ctx.fill();
            // Value on top
            ctx.fillStyle = '#374151'; ctx.font = '11px Inter,sans-serif'; ctx.textAlign = 'center';
            ctx.fillText(val, x + barWidth / 2, y - 6);
            // Label
            ctx.fillStyle = '#6B7280'; ctx.font = '10px Inter,sans-serif';
            ctx.save(); ctx.translate(x + barWidth / 2, h - padding.bottom + 12);
            ctx.rotate(-0.4);
            ctx.fillText(labels[idx] || '', 0, 0);
            ctx.restore();
        });
    }

    function createLineChart(canvasId, labels, data, color) {
        var canvas = getCanvas(canvasId);
        if (!canvas) return;
        var ctx = canvas.getContext('2d');
        var w = canvas.width, h = canvas.height;
        var padding = { top: 20, right: 20, bottom: 50, left: 60 };
        var chartW = w - padding.left - padding.right;
        var chartH = h - padding.top - padding.bottom;
        var max = Math.max.apply(null, data) * 1.1 || 10;
        var lineColor = color || '#4F46E5';

        ctx.clearRect(0, 0, w, h);

        // Grid
        ctx.strokeStyle = '#E5E7EB'; ctx.lineWidth = 1;
        for (var i = 0; i <= 5; i++) {
            var y = padding.top + chartH - (chartH / 5) * i;
            ctx.beginPath(); ctx.moveTo(padding.left, y); ctx.lineTo(w - padding.right, y); ctx.stroke();
            ctx.fillStyle = '#6B7280'; ctx.font = '11px Inter,sans-serif'; ctx.textAlign = 'right';
            ctx.fillText(Math.round(max / 5 * i), padding.left - 8, y + 4);
        }

        // Line
        var points = [];
        data.forEach(function(val, idx) {
            var x = padding.left + (idx / (data.length - 1 || 1)) * chartW;
            var y = padding.top + chartH - (val / max) * chartH;
            points.push({ x: x, y: y });
        });

        // Area fill
        ctx.beginPath();
        ctx.moveTo(points[0].x, padding.top + chartH);
        points.forEach(function(p) { ctx.lineTo(p.x, p.y); });
        ctx.lineTo(points[points.length - 1].x, padding.top + chartH);
        ctx.closePath();
        var grad = ctx.createLinearGradient(0, padding.top, 0, padding.top + chartH);
        grad.addColorStop(0, lineColor + '30');
        grad.addColorStop(1, lineColor + '05');
        ctx.fillStyle = grad;
        ctx.fill();

        // Line
        ctx.beginPath();
        ctx.strokeStyle = lineColor; ctx.lineWidth = 2;
        points.forEach(function(p, i) { i === 0 ? ctx.moveTo(p.x, p.y) : ctx.lineTo(p.x, p.y); });
        ctx.stroke();

        // Points and labels
        points.forEach(function(p, i) {
            ctx.beginPath(); ctx.arc(p.x, p.y, 4, 0, Math.PI * 2);
            ctx.fillStyle = lineColor; ctx.fill();
            ctx.fillStyle = '#fff'; ctx.beginPath(); ctx.arc(p.x, p.y, 2, 0, Math.PI * 2); ctx.fill();
            ctx.fillStyle = '#6B7280'; ctx.font = '10px Inter,sans-serif'; ctx.textAlign = 'center';
            ctx.fillText(labels[i] || '', p.x, h - padding.bottom + 16);
        });
    }

    function createPieChart(canvasId, labels, data, customColors) {
        var canvas = getCanvas(canvasId);
        if (!canvas) return;
        var ctx = canvas.getContext('2d');
        var w = canvas.width, h = canvas.height;
        var cx = w * 0.4, cy = h / 2;
        var radius = Math.min(cx, cy) - 30;
        var total = data.reduce(function(a, b) { return a + b; }, 0) || 1;
        var cols = customColors || colors;

        ctx.clearRect(0, 0, w, h);

        var startAngle = -Math.PI / 2;
        data.forEach(function(val, idx) {
            var sliceAngle = (val / total) * Math.PI * 2;
            ctx.beginPath();
            ctx.moveTo(cx, cy);
            ctx.arc(cx, cy, radius, startAngle, startAngle + sliceAngle);
            ctx.closePath();
            ctx.fillStyle = cols[idx % cols.length];
            ctx.fill();
            ctx.strokeStyle = '#fff'; ctx.lineWidth = 2; ctx.stroke();
            startAngle += sliceAngle;
        });

        // Donut hole
        ctx.beginPath(); ctx.arc(cx, cy, radius * 0.55, 0, Math.PI * 2);
        ctx.fillStyle = '#fff'; ctx.fill();

        // Total in center
        ctx.fillStyle = '#374151'; ctx.font = 'bold 18px Inter,sans-serif'; ctx.textAlign = 'center';
        ctx.fillText(total, cx, cy + 6);

        // Legend
        var legendX = w * 0.7, legendY = 30;
        labels.forEach(function(label, idx) {
            ctx.fillStyle = cols[idx % cols.length];
            ctx.fillRect(legendX, legendY + idx * 24, 12, 12);
            ctx.fillStyle = '#374151'; ctx.font = '12px Inter,sans-serif'; ctx.textAlign = 'left';
            var pct = total > 0 ? Math.round(data[idx] / total * 100) : 0;
            ctx.fillText(label + ' (' + data[idx] + ' - ' + pct + '%)', legendX + 18, legendY + idx * 24 + 10);
        });
    }

    return {
        createBarChart: createBarChart,
        createLineChart: createLineChart,
        createPieChart: createPieChart,
        colors: colors
    };
})();
