import { useState } from "react";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import ball from "../assets/balls.png";
import {
  BarChart,
  Bar,
  LineChart,
  Line,
  XAxis,
  YAxis,
  CartesianGrid,
  ResponsiveContainer,
  Legend,
  ComposedChart,
} from "recharts";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog";
import { Badge } from "@/components/ui/badge";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import { Eye, Trash2, X } from "lucide-react";

export function Analytics() {
  const [isAddDialogOpen, setIsAddDialogOpen] = useState(false);
  const [newRole, setNewRole] = useState({
    id: "",
    name: "",
  });
   const statsCards = [
    { label: "Total Events", value: "60", color: "text-pink-400" },
    { label: "Completed Events", value: "40", color: "text-blue-400" },
    { label: "Total Teams", value: "20", color: "text-orange-400" },
    { label: "Total Matches", value: "20", color: "text-purple-400" },
  ];
 const analyticsData = [
    { name: "Jan", teams: 65, percentage: 40 },
    { name: "Feb", teams: 80, percentage: 45 },
    { name: "Mar", teams: 55, percentage: 35 },
    { name: "Apr", teams: 68, percentage: 50 },
    { name: "May", teams: 85, percentage: 60 },
    { name: "Jun", teams: 90, percentage: 55 },
    { name: "Jul", teams: 75, percentage: 70 },
    { name: "Aug", teams: 60, percentage: 65 },
    { name: "Sep", teams: 70, percentage: 45 },
    { name: "Oct", teams: 85, percentage: 40 },
    { name: "Nov", teams: 65, percentage: 35 },
    { name: "Dec", teams: 60, percentage: 30 },
  ];

  const [roles] = useState([
    { id: "001", name: "Admin" },
    { id: "002", name: "Team Lead" },
    { id: "003", name: "Team Lead" },
    { id: "004", name: "Team Lead" },
    { id: "005", name: "Admin" },
    { id: "006", name: "Team Lead" },
    { id: "007", name: "Team Lead" },
    { id: "008", name: "Admin" },
    { id: "009", name: "Team Lead" },
    { id: "010", name: "Team Lead" },
    { id: "011", name: "Admin" },
    { id: "012", name: "Team Lead" },
  ]);

  const handleAddRole = () => {
    console.log("Adding role:", newRole);
    setIsAddDialogOpen(false);
    setNewRole({ id: "", name: "" });
  };

  const generateNextId = () => {
    const maxId = Math.max(...roles.map((r) => parseInt(r.id)));
    return `R - ${String(maxId + 1).padStart(3, "0")}`;
  };

  return (
    <>
      <div className="relative bg-playli-primary-dark mb-3  rounded-md p-4 sm:p-6 lg:px-10 overflow-hidden">
                      <div className="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-y-6 md:gap-y-0 relative z-10">
                        {statsCards.map((item, index) => (
                          <div
                            key={index}
                            className={`flex flex-col items-start flex-1 m-1 text-white ${
                              index !== statsCards.length - 1
                                ? "border-r border-gray-600"
                                : ""
                            }`}
                          >
                            <span
                              className={`text-lg md:text-2xl font-bold ${item.color}`}
                            >
                              {item.value}
                            </span>
                            <span className="text-xs md:text-xs text-gray-300 mt-1">
                              {item.label}
                            </span>
                          </div>
                        ))}
                      </div>
          
                      {/* Image on Right */}
                      <img
                        src={ball}
                        alt="sports"
                        className="absolute bottom-2 right-3 bottom-0 w-[100px] md:w-[120px] lg:w-[120px] z-0"
                      />
                    </div>
    <Card className="bg-playli-primary-dark border-gray-700">

        <div className="bg-playli-primary-dark rounded-lg p-6 mb-6 shadow">
         
            <div className="flex justify-between items-center mb-6">
              <h3 className="text-lg font-semibold text-white font-poppins">
                Analytics
              </h3>
              <Select defaultValue="may-2025">
                <SelectTrigger className="w-32 bg-playli-primary-dark border-gray-600 text-white">
                  <SelectValue />
                </SelectTrigger>
                <SelectContent className="bg-playli-primary-dark border-gray-600">
                  <SelectItem value="may-2025" className="text-white">
                    May 2025
                  </SelectItem>
                  <SelectItem value="april-2025" className="text-white">
                    April 2025
                  </SelectItem>
                  <SelectItem value="march-2025" className="text-white">
                    March 2025
                  </SelectItem>
                </SelectContent>
              </Select>
            </div>

            <div className="h-80 w-full">
              <ResponsiveContainer width="100%" height="100%">
                <ComposedChart data={analyticsData}>
                  <CartesianGrid
                    strokeDasharray="3 3"
                    stroke="rgba(107, 114, 128, 0.3)"
                  />
                  <XAxis dataKey="name" stroke="#9CA3AF" fontSize={12} />
                  <YAxis
                    stroke="#9CA3AF"
                    fontSize={12}
                    tickFormatter={(value) => `${value}%`}
                  />
                  <Bar
                    dataKey="teams"
                    fill="#3B82F6"
                    radius={[4, 4, 0, 0]}
                    opacity={0.8}
                  />
                  <Line
                    type="monotone"
                    dataKey="percentage"
                    stroke="#10B981"
                    strokeWidth={3}
                    dot={{ fill: "#10B981", strokeWidth: 1, r: 6 }}
                  />
                </ComposedChart>
              </ResponsiveContainer>
            </div>

            <div className="flex items-center justify-center space-x-6 mt-4">
              <div className="flex items-center space-x-2 bg-transparent ">
                <div className="w-3 h-3 bg-blue-500 rounded-full"></div>
                <span className="text-sm text-gray-400">Teams</span>
              </div>
              <div className="flex items-center space-x-2 bg-transparent ">
                <div className="w-3 h-3 bg-green-500 rounded-full"></div>
                <span className="text-sm text-gray-400">Percentage</span>
              </div>
            </div>
          </div> 
    </Card>
    </>
  );
}
