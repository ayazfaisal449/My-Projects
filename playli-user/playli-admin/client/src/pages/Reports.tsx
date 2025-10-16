import { useState } from "react";
import { Search, Eye, Trash2 } from "lucide-react";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Badge } from "@/components/ui/badge";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import UserDetailsModal from "@/components/modals/UserDetailsModal";
import ReportDetailsModal from "@/components/modals/ReportDetailsModal";

// Static user data to match the design
const staticReport = [
  {
    id: 1234,
    username: "Francine Jackson",
    reported: "Football Event",
    date: "01/06/2025",
    eventlink: "Event A",
    status: "Close",
    avatar:
      "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face",
  },
  {
    id: 1234,
    username: "Sandra Cooper",
    reported: "Football Event",
    date: "01/06/2025",
    eventlink: "Event B",
    status: "Open",
    avatar:
      "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face",
  },
  {
    id: 1234,
    username: "Marie Hayes",
    reported: "Football Event",
    date: "01/06/2025",
    eventlink: "Event A",
    status: "Close",
    avatar:
      "https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?w=100&h=100&fit=crop&crop=face",
  },
  {
    id: 1234,
    username: "Alex Henderson",
    reported: "Football Event",
    date: "01/06/2025",
    eventlink: "Event B",
    status: "Open",
    avatar:
      "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&crop=face",
  },
  {
    id: 1234,
    username: "Kyle Sanders",
    reported: "Football Event",
    date: "01/06/2025",
    eventlink: "Event A",
    status: "Close",
    avatar:
      "https://images.unsplash.com/photo-1507591064344-4c6ce005b128?w=100&h=100&fit=crop&crop=face",
  },
  {
    id: 1234,
    username: "Beatrice Henderson",
    reported: "Football Event",
    date: "01/06/2025",
    eventlink: "Event B",
    status: "Open",
    avatar:
      "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face",
  },
  {
    id: 1234,
    username: "Danielle Rivera",
    reported: "Football Event",
    date: "01/06/2025",
    eventlink: "Event A",
    status: "Close",
    avatar:
      "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face",
  },
  {
    id: 1234,
    username: "Anthony Gordon",
    reported: "Football Event",
    date: "01/06/2025",
    eventlink: "Event A",
    status: "Open",
    avatar:
      "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=face",
  },
  {
    id: 1234,
    username: "Emma Vargas",
    reported: "Football Event",
    date: "01/06/2025",
    eventlink: "Event B",
    status: "Close",
    avatar:
      "https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?w=100&h=100&fit=crop&crop=face",
  },
  {
    id: 1234,
    username: "Bianca Gray",
    reported: "Football Event",
    date: "01/06/2025",
    eventlink: "Event A",
    status: "Open",
    avatar:
      "https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&h=100&fit=crop&crop=face",
  },
  {
    id: 1234,
    username: "Frank Wade",
    reported: "Football Event",
    date: "01/06/2025",
    eventlink: "Event B",
    status: "Close",
    avatar:
      "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face",
  },
  {
    id: 1234,
    username: "Carolyn Ramirez",
    reported: "Football Event",
    date: "01/06/2025",
    eventlink: "Event A",
    status: "Open",
    avatar:
      "https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?w=100&h=100&fit=crop&crop=face",
  },
  {
    id: 1234,
    username: "Louisa Lawson",
    reported: "Football Event",
    date: "01/06/2025",
    eventlink: "Event B",
    status: "Close",
    avatar:
      "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face",
  },
];

export default function Users() {
  const [searchTerm, setSearchTerm] = useState("");
  const [selectedUser, setSelectedUser] = useState<any>(null);
  const [showDetails, setShowDetails] = useState(false);

  const filteredUsers = staticReport.filter(
    (user) =>
      user.username.toLowerCase().includes(searchTerm.toLowerCase()) ||
      user.reported.toLowerCase().includes(searchTerm.toLowerCase())
  );

  const handleViewDetails = (user: any) => {
    setSelectedUser({
      id: user.id,
      username: user.username,
      password: "password",
      fullName: user.username,
      reported: user.reported,
      address: "5219 Yoshiko Shoal, Leschfurt, Hawaii, 08309, USA",
      role: "User",
      gender: "11 Months",
      phoneNumber: "One Time",
      dateOfBirth: "Beginner",
      city: "Leschfurt",
      state: "Hawaii",
      zipcode: "08309",
      avatar: user.avatar,
      createdAt: new Date(),
    });
    setShowDetails(true);
  };

  return (
    <div className="p-6">
      <Card className="playli-secondary border-gray-700">
        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-4">
          <CardTitle className="text-xl font-semibold text-white">
            Reports
          </CardTitle>
          <div className="relative w-80">
            <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4" />
            <Input
              placeholder="Search here..."
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
              className="pl-10 bg-gray-700 text-white border-gray-600 focus:border-playli-accent"
            />
          </div>
        </CardHeader>

        <CardContent>
          <div className="rounded-lg overflow-hidden">
            <Table>
              <TableHeader style={{ backgroundColor: "#16db6521" }}>
                <TableRow className="border-gray-700 hover:bg-gray-800">
                  <TableHead className="text-gray-400 font-medium">
                    Report Id
                  </TableHead>
                  <TableHead className="text-gray-400 font-medium">
                    Reported By
                  </TableHead>
                  <TableHead className="text-gray-400 font-medium">
                    What Was Reported
                  </TableHead>
                  <TableHead className="text-gray-400 font-medium">
                    Date
                  </TableHead>
                  <TableHead className="text-gray-400 font-medium">
                    Event Link
                  </TableHead>
                  <TableHead className="text-gray-400 font-medium">
                    Status
                  </TableHead>
                  <TableHead className="text-gray-400 font-medium ">
                    Action
                  </TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {filteredUsers.length === 0 ? (
                  <TableRow>
                    <TableCell
                      colSpan={4}
                      className="text-center py-8 text-gray-400"
                    >
                      No users found
                    </TableCell>
                  </TableRow>
                ) : (
                  filteredUsers.map((user) => (
                    <TableRow
                      key={user.id}
                      className="border-gray-700 hover:bg-gray-800"
                    >
                      <TableCell className="text-gray-300 text-sm">
                        {user.id}
                      </TableCell>
                      <TableCell className="py-0 text-sm">
                        <div className="flex items-center space-x-3">
                          <Avatar className="w-10 h-10 ">
                            <AvatarImage src={user.avatar} />
                            <AvatarFallback className="bg-gray-600">
                              {user.username
                                .split(" ")
                                .map((n) => n[0])
                                .join("")}
                            </AvatarFallback>
                          </Avatar>
                          <span className="text-gray-300 font-bold">
                            {user.username}
                          </span>
                        </div>
                      </TableCell>
                      <TableCell className="text-gray-300 text-sm">
                        {user.reported}
                      </TableCell>
                      <TableCell className="text-gray-300 text-sm">
                        {user.date}
                      </TableCell>
                      <TableCell className="text-playli-blue  font-medium underline">
                        {user.eventlink}
                      </TableCell>
                      <TableCell className="text-gray-300 text-sm">
                        <Badge
                          className={
                            user.status === "Open"
                              ? "bg-emerald-500/20 text-emerald-400 hover:bg-emerald-500/30"
                              : "bg-red-500/20 text-red-400 hover:bg-red-500/30"
                          }
                        >
                          {" "}
                          {user.status}{" "}
                        </Badge>
                      </TableCell>

                      {/*  */}
                      <TableCell className="">
                        <div className="flex  space-x-0">
                          <Button
                            variant="ghost"
                            size="sm"
                            onClick={() => handleViewDetails(user)}
                            className="text-blue-400 hover:text-blue-300 hover:bg-blue-900"
                          >
                            <Eye className="w-5 h-5" />
                          </Button>
                          <Button
                            variant="ghost"
                            size="sm"
                            className="text-red-400 hover:text-red-300 hover:bg-red-900"
                          >
                            <Trash2 className="w-5 h-5" />
                          </Button>
                        </div>
                      </TableCell>
                    </TableRow>
                  ))
                )}
              </TableBody>
            </Table>
          </div>

          {/* Pagination */}
          <div className="flex items-center justify-between pt-6">
            <p className="text-sm text-gray-400">
              Showing 1 to 12 of 57 entries
            </p>
            <div className="flex items-center space-x-2">
              <Button
                variant="outline"
                size="sm"
                className="border-gray-600 text-gray-400 hover:bg-gray-700 rounded-full w-8 h-8 p-0"
              >
                &lt;
              </Button>
              <div className="flex space-x-1">
                {[1, 2, 3, 4, 5, 6, 7, 8].map((page) => (
                  <Button
                    key={page}
                    variant={page === 2 ? "default" : "ghost"}
                    size="sm"
                    className={
                      page === 2
                        ? "bg-playli-accent text-white hover:bg-playli-accent/90 rounded-full w-8 h-8 p-0"
                        : "text-gray-400 hover:bg-gray-700 rounded-full w-8 h-8 p-0"
                    }
                  >
                    {page}
                  </Button>
                ))}
              </div>
              <Button
                variant="outline"
                size="sm"
                className="border-gray-600 text-gray-400 hover:bg-gray-700 rounded-full w-8 h-8 p-0"
              >
                &gt;
              </Button>
            </div>
          </div>
        </CardContent>
      </Card>
      <ReportDetailsModal
        report={selectedUser}
        isOpen={showDetails}
        onClose={() => setShowDetails(false)}
      />
      {/* <UserDetailsModal
        user={selectedUser}
        isOpen={showDetails}
        onClose={() => setShowDetails(false)}
      /> */}
    </div>
  );
}
