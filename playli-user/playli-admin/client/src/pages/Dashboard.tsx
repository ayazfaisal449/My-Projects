import { useQuery } from "@tanstack/react-query";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { Users, Calendar, Gem } from "lucide-react";
import DashboardChart from "@/components/DashboardChart";
import type { DashboardMetrics } from "@/lib/types";

export default function Dashboard() {
  const { data: metrics, isLoading } = useQuery<DashboardMetrics>({
    queryKey: ["/api/dashboard/metrics"],
  });

  if (isLoading) {
    return (
      <div className="p-6">
        <h2 className="text-2xl font-bold text-white mb-6">Dashboard</h2>
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          {[1, 2, 3].map((i) => (
            <Card key={i} className="playli-secondary border-gray-700">
              <CardContent className="p-6">
                <div className="flex items-center justify-between">
                  <div className="space-y-2">
                    <div className="h-4 bg-gray-700 rounded animate-pulse" />
                    <div className="h-8 bg-gray-700 rounded animate-pulse" />
                  </div>
                  <div className="w-12 h-12 bg-gray-700 rounded-lg animate-pulse" />
                </div>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    );
  }

  return (
    <div className="p-6">
      
      
      {/* Metric Cards */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">
        <Card className="playli-secondary border-gray-700">
          <CardContent className="p-6">
            <div className="flex items-center justify-between">
              <div>
                <p className="text-gray-400  mb-1">Total Users</p>
                <p className="text-3xl font-bold text-white">{metrics?.totalUsers || 10}</p>
              </div>
              <div className="bg-blue-500 p-3 rounded-lg">
                <Users className="text-white w-6 h-6" />
              </div>
            </div>
          </CardContent>
        </Card>

        <Card className="playli-secondary border-gray-700">
          <CardContent className="p-6">
            <div className="flex items-center justify-between">
              <div>
                <p className="text-gray-400 mb-1">Total Events</p>
                <p className="text-3xl font-bold text-white">{metrics?.totalEvents || 10}</p>
              </div>
              <div className="bg-green-500 p-3 rounded-lg">
                <Calendar className="text-white w-6 h-6" />
              </div>
            </div>
          </CardContent>
        </Card>

        <Card className="playli-secondary border-gray-700">
          <CardContent className="p-6">
            <div className="flex items-center justify-between">
              <div>
                <p className="text-gray-400  mb-1">Paid Users</p>
                <p className="text-3xl font-bold text-white">{metrics?.paidUsers || 6}</p>
              </div>
              <div className="bg-red-500 p-3 rounded-lg">
                <Gem className="text-white w-6 h-6" />
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Analytics Chart */}
      <Card className="playli-secondary border-gray-700">
        <CardHeader>
          <div className="flex items-center justify-between">
            <CardTitle className="text-lg font-semibold text-white">Analytics</CardTitle>
            <Select defaultValue="may2025">
              <SelectTrigger className="w-32 bg-gray-700 text-white border-gray-600">
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="may2025">May 2025</SelectItem>
                <SelectItem value="april2025">April 2025</SelectItem>
                <SelectItem value="march2025">March 2025</SelectItem>
              </SelectContent>
            </Select>
          </div>
        </CardHeader>
        <CardContent>
          <DashboardChart />
          <div className="flex items-center justify-center space-x-6 mt-4 border-gray-600">
            <div className="flex items-center space-x-2 p-3 border-gray-600 bg-gray-800  rounded-md">
              <div className="w-3 h-3 bg-blue-600 rounded-full"></div>
              <span className="text-sm text-gray-400">Total Users</span>
            </div>
            <div className="flex items-center space-x-2 p-3 border-gray-600 bg-gray-800  rounded-md">
              <div className="w-3 h-3 bg-success-600 rounded-full"></div>
              <span className="text-sm text-gray-400">Total Events</span>
            </div>
          </div>
        </CardContent>
      </Card>
    </div>
  );
}
