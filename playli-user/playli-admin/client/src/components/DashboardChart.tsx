import { useEffect, useRef } from "react";

interface ChartData {
  bars: number[];
  trend: number[];
}

interface DashboardChartProps {
  data?: ChartData;
}

export default function DashboardChart({ data }: DashboardChartProps) {
  const canvasRef = useRef<HTMLCanvasElement>(null);

  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;

    const ctx = canvas.getContext("2d");
    if (!ctx) return;

    // Set canvas size with high DPI support
    const rect = canvas.getBoundingClientRect();
    const dpr = window.devicePixelRatio || 1;
    canvas.width = rect.width * dpr;
    canvas.height = rect.height * dpr;
    ctx.scale(dpr, dpr);

    const width = rect.width;
    const height = rect.height;

    // Clear canvas
    ctx.clearRect(0, 0, width, height);

    // Sample data
    const barData = data?.bars || [60, 80, 55, 70, 85, 90, 75, 65, 95, 70, 80, 85];
    const trendData = data?.trend || [45, 50, 55, 60, 65, 70, 68, 65, 70, 75, 72, 70];

    const maxValue = Math.max(...barData, ...trendData);
    const barWidth = (width / barData.length) * 0.2; // Thicker bars
    const barSpacing = width / barData.length;
    const chartHeight = height - 30; // Space for axes and labels

    // Draw background
    ctx.fillStyle = "#112032"; // Dark background
    ctx.fillRect(0, 0, width, height);

    // Draw dashed grid lines
    ctx.strokeStyle = "#2a3b4f"; // Light grid color
    ctx.lineWidth = 0.5;
    ctx.setLineDash([5, 5]); // Dashed lines
    for (let i = 0; i <= 5; i++) {
      const y = height - 40 - (i / 5) * chartHeight;
      ctx.beginPath();
      ctx.moveTo(50, y); // Start after y-axis
      ctx.lineTo(width, y);
      ctx.stroke();
    }
    ctx.setLineDash([]); // Reset to solid line

    // Draw x-axis and y-axis
    ctx.strokeStyle = "#2a3b4f";
    ctx.lineWidth = 1;
    ctx.beginPath();
    ctx.moveTo(50, height - 40); // X-axis
    ctx.lineTo(width, height - 40);
    ctx.moveTo(50, 0); // Y-axis
    ctx.lineTo(50, height - 40);
    ctx.stroke();

    // Draw bars with thicker appearance and green color
    ctx.fillStyle = "#7367F0"; // Green bars
    barData.forEach((value, index) => {
      const barHeight = (value / maxValue) * chartHeight;
      const x = index * barSpacing + barSpacing * 0.8;
      const y = height - barHeight - 40;

      ctx.beginPath();
      ctx.roundRect(x, y, barWidth, barHeight, [4, 4, 0, 0]);
      ctx.fill();
      ctx.strokeStyle = "#7367F0"; // Darker green border
      ctx.lineWidth = 1;
      ctx.stroke();
    });

    // Draw trend line in green with thicker line
    ctx.strokeStyle = "#16DB65";
    ctx.lineWidth = 4; // Thicker trend line
    ctx.lineCap = "round";
    ctx.lineJoin = "round";

    ctx.beginPath();
    trendData.forEach((value, index) => {
      const x = index * barSpacing + barSpacing * 0.5;
      const y = height - (value / maxValue) * chartHeight - 40;

      if (index === 0) {
        ctx.moveTo(x + 50, y); // Offset for y-axis
      } else {
        ctx.lineTo(x + 50, y);
      }
    });
    ctx.stroke();

    // Draw trend line points
    ctx.fillStyle = "#16DB65";
    trendData.forEach((value, index) => {
      const x = index * barSpacing + barSpacing * 0.5;
      const y = height - (value / maxValue) * chartHeight - 40;

      ctx.beginPath();
      ctx.arc(x + 50, y, 6, 0, 2 * Math.PI);
      ctx.fill();
    });

    // Draw x-axis labels
    ctx.fillStyle = "#a0aec0";
    ctx.font = "12px Arial";
    ctx.textAlign = "center";
    barData.forEach((_, index) => {
      const x = (index * barSpacing + barSpacing * 0.5) + 50; // Offset for y-axis
      ctx.fillText(`E${index + 1}`, x, height - 20);
    });

    // Draw y-axis labels
    ctx.textAlign = "right";
    [10, 20, 30, 40, 50,60,70,80].forEach((value) => {
      const y = height - (value / maxValue) * chartHeight - 40;
      ctx.fillText(value.toString(), 45, y + 5);
    });
  }, [data]);

  return (
    <div className="h-80 w-full">
      <canvas
        ref={canvasRef}
        className="w-full h-full"
        style={{ width: "100%", height: "100%" }}
      />
    </div>
  );
}

// import {
//   ComposedChart,
//   Bar,
//   Line,
//   XAxis,
//   YAxis,
//   ResponsiveContainer,
// } from "recharts";

// const data = [
//   { month: "", users: 65, events: 40 },
//   { month: "", users: 78, events: 45 },
//   { month: "", users: 56, events: 50 },
//   { month: "", users: 67, events: 48 },
//   { month: "", users: 54, events: 55 },
//   { month: "", users: 89, events: 60 },
//   { month: "", users: 75, events: 50 },
//   { month: "", users: 65, events: 58 },
//   { month: "", users: 78, events: 42 },
//   { month: "", users: 62, events: 65 },
// ];

// export default function DashboardChart() {
//   return (
//     <div className="w-full h-80 md:h-96">
//       <ResponsiveContainer width="100%" height="100%">
//         <ComposedChart
//           data={data}
//           margin={{ top: 20, right: 20, bottom: 20, left: 40 }}
//         >
//           <XAxis
//             dataKey="month"
//             axisLine={false}
//             tickLine={false}
//             tick={false}
//           />
//           <YAxis
//             axisLine={false}
//             tickLine={false}
//             tick={{ fill: "hsl(var(--analytics-muted))", fontSize: 12 }}
//             tickFormatter={(value) => `${value}%`}
//             domain={[10, 80]}
//             ticks={[10, 20, 30, 40, 50, 60, 70, 80]}
//           />
//           <Bar
//             dataKey="users"
//             fill="hsl(var(--analytics-bar))"
//             radius={[4, 4, 0, 0]}
//             barSize={24}
//           />
//           <Line
//             type="monotone"
//             dataKey="events"
//             stroke="hsl(var(--analytics-line))"
//             strokeWidth={3}
//             dot={{ fill: "hsl(var(--analytics-line))", strokeWidth: 0, r: 4 }}
//             activeDot={{ r: 6, fill: "hsl(var(--analytics-line))" }}
//           />
//         </ComposedChart>
//       </ResponsiveContainer>
//     </div>
//   );
// }
