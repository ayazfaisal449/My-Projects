import { useState } from "react";
import { Search, Eye, Trash2 } from "lucide-react";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import { Badge } from "@/components/ui/badge";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import PaymentDetailsModal from "@/components/modals/PaymentDetailsModal";

// Static payments data to match the design
const staticPayments = [
  {
    id: 1,
    userName: "Francine Jackson",
    userAvatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face",
    eventName: "Europa Gala",
    paymentStatus: "Pro Boosted",
    paymentMethod: "Credit Card",
    paymentType: "One Time",
    userId: 1,
    startDate: new Date("2024-11-01"),
    endDate: new Date("2024-12-31"),
    createdAt: new Date("2024-11-01"),
    user: {
      id: 1,
      fullName: "Francine Jackson",
      email: "francine@gmail.com",
      avatar: "https://images.unsplash.com/photo-1494790108755-2616b612b5c0?w=100&h=100&fit=crop&crop=face"
    }
  },
  {
    id: 2,
    userName: "Sandra Cooper",
    userAvatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face",
    eventName: "FestivU",
    paymentStatus: "Standard Boosted",
    paymentMethod: "PayPal",
    paymentType: "Subscription",
    userId: 2,
    startDate: new Date("2024-10-15"),
    endDate: new Date("2024-11-30"),
    createdAt: new Date("2024-10-15"),
    user: {
      id: 2,
      fullName: "Sandra Cooper",
      email: "sandra@gmail.com",
      avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face"
    }
  },
  {
    id: 3,
    userName: "Marie Hayes",
    userAvatar: "https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?w=100&h=100&fit=crop&crop=face",
    eventName: "Oriental Carnival",
    paymentStatus: "Light Boosted",
    paymentMethod: "Bank Transfer",
    paymentType: "One Time",
    userId: 3,
    startDate: new Date("2024-11-10"),
    endDate: new Date("2024-12-15"),
    createdAt: new Date("2024-11-10"),
    user: {
      id: 3,
      fullName: "Marie Hayes",
      email: "marie@gmail.com",
      avatar: "https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?w=100&h=100&fit=crop&crop=face"
    }
  },
  {
    id: 4,
    userName: "Alex Henderson",
    userAvatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&crop=face",
    eventName: "Europa Gala",
    paymentStatus: "Pro Boosted",
    paymentMethod: "Credit Card",
    paymentType: "Subscription",
    userId: 4,
    startDate: new Date("2024-10-20"),
    endDate: new Date("2024-12-20"),
    createdAt: new Date("2024-10-20"),
    user: {
      id: 4,
      fullName: "Alex Henderson",
      email: "alex@gmail.com",
      avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&crop=face"
    }
  },
  {
    id: 5,
    userName: "Kyle Sanders",
    userAvatar: "https://images.unsplash.com/photo-1507591064344-4c6ce005b128?w=100&h=100&fit=crop&crop=face",
    eventName: "Oriental Carnival",
    paymentStatus: "Standard Boosted",
    paymentMethod: "paypal  ",
    paymentType: "One Time",
    userId: 5,
    startDate: new Date("2024-11-05"),
    endDate: new Date("2024-11-25"),
    createdAt: new Date("2024-11-05"),
    user: {
      id: 5,
      fullName: "Kyle Sanders",
      email: "kyle@gmail.com",
      avatar: "https://images.unsplash.com/photo-1507591064344-4c6ce005b128?w=100&h=100&fit=crop&crop=face"
    }
  },
  {
    id: 6,
    userName: "Beatrice Henderson",
    userAvatar: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face",
    eventName: "Oriental Carnival",
    paymentStatus: "Light Boosted",
    paymentMethod: "Credit Card",
    paymentType: "Subscription",
    userId: 6,
    startDate: new Date("2024-10-25"),
    endDate: new Date("2024-12-05"),
    createdAt: new Date("2024-10-25"),
    user: {
      id: 6,
      fullName: "Beatrice Henderson",
      email: "beatrice@gmail.com",
      avatar: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face"
    }
  },
  {
    id: 7,
    userName: "Danielle Rivera",
    userAvatar: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face",
    eventName: "Europa Gala",
    paymentStatus: "Pro Boosted",
    paymentMethod: "PayPal",
    paymentType: "One Time",
    userId: 7,
    startDate: new Date("2024-11-01"),
    endDate: new Date("2024-12-10"),
    createdAt: new Date("2024-11-01"),
    user: {
      id: 7,
      fullName: "Danielle Rivera",
      email: "danielle@gmail.com",
      avatar: "https://images.unsplash.com/photo-1494790108755-2616b612b5c0?w=100&h=100&fit=crop&crop=face"
    }
  },
  {
    id: 8,
    userName: "Anthony Gordon",
    userAvatar: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=face",
    eventName: "FestivU",
    paymentStatus: "Standard Boosted",
    paymentMethod: "Bank Transfer",
    paymentType: "Subscription",
    userId: 8,
    startDate: new Date("2024-10-18"),
    endDate: new Date("2024-11-28"),
    createdAt: new Date("2024-10-18"),
    user: {
      id: 8,
      fullName: "Anthony Gordon",
      email: "anthony@gmail.com",
      avatar: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=face"
    }
  },
  {
    id: 9,
    userName: "Emma Vargas",
    userAvatar: "https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?w=100&h=100&fit=crop&crop=face",
    eventName: "Europa Gala",
    paymentStatus: "Light Boosted",
    paymentMethod: "Credit Card",
    paymentType: "One Time",
    userId: 9,
    startDate: new Date("2024-11-08"),
    endDate: new Date("2024-12-18"),
    createdAt: new Date("2024-11-08"),
    user: {
      id: 9,
      fullName: "Emma Vargas",
      email: "emma@gmail.com",
      avatar: "https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?w=100&h=100&fit=crop&crop=face"
    }
  },
  {
    id: 10,
    userName: "Bianca Gray",
    userAvatar: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&h=100&fit=crop&crop=face",
    eventName: "Oriental Carnival",
    paymentStatus: "Pro Boosted",
    paymentMethod: "Digital Wallet",
    paymentType: "Subscription",
    userId: 10,
    startDate: new Date("2024-10-28"),
    endDate: new Date("2024-12-08"),
    createdAt: new Date("2024-10-28"),
    user: {
      id: 10,
      fullName: "Bianca Gray",
      email: "bianca@gmail.com",
      avatar: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&h=100&fit=crop&crop=face"
    }
  },
  {
    id: 11,
    userName: "Frank Wade",
    userAvatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face",
    eventName: "Europa Gala",
    paymentStatus: "Standard Boosted",
    paymentMethod: "PayPal",
    paymentType: "One Time",
    userId: 11,
    startDate: new Date("2024-11-12"),
    endDate: new Date("2024-12-22"),
    createdAt: new Date("2024-11-12"),
    user: {
      id: 11,
      fullName: "Frank Wade",
      email: "frank@gmail.com",
      avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face"
    }
  },
  {
    id: 12,
    userName: "Carolyn Ramirez",
    userAvatar: "https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?w=100&h=100&fit=crop&crop=face",
    eventName: "FestivU",
    paymentStatus: "Light Boosted",
    paymentMethod: "Bank Transfer",
    paymentType: "Subscription",
    userId: 12,
    startDate: new Date("2024-10-22"),
    endDate: new Date("2024-12-02"),
    createdAt: new Date("2024-10-22"),
    user: {
      id: 12,
      fullName: "Carolyn Ramirez",
      email: "carolyn@gmail.com",
      avatar: "https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?w=100&h=100&fit=crop&crop=face"
    }
  }
];

export default function Payments() {
  const [searchTerm, setSearchTerm] = useState("");
  const [selectedPayment, setSelectedPayment] = useState<any>(null);
  const [showDetails, setShowDetails] = useState(false);

  const filteredPayments = staticPayments.filter(payment =>
    payment.userName.toLowerCase().includes(searchTerm.toLowerCase()) ||
    payment.eventName.toLowerCase().includes(searchTerm.toLowerCase()) ||
    payment.paymentStatus.toLowerCase().includes(searchTerm.toLowerCase()) 
  );

  const handleViewDetails = (payment: any) => {
    setSelectedPayment(payment);
    setShowDetails(true);
  };

  const getStatusBadgeColor = (status: string) => {
    switch (status) {
      case "Pro Boosted":
        return "text-playli-accent ";
      case "Standard Boosted":
        return "text-yellow-500 ";
      case "Light Boosted":
        return "text-blue-500 ";
      default:
        return "text-gray-500 ";
    }
  };

  return (
    <div className="p-6">
      <Card className="playli-secondary border-gray-700">
        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-4">
          <CardTitle className="text-xl font-semibold text-white">Payments</CardTitle>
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
                  <TableHead className="text-gray-400 font-medium">User Name</TableHead>
                  <TableHead className="text-gray-400 font-medium">Payment Type</TableHead>
                  <TableHead className="text-gray-400 font-medium">Payment Status</TableHead>
               <TableHead className="text-gray-400 font-medium ">Action</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {filteredPayments.length === 0 ? (
                  <TableRow>
                    <TableCell colSpan={5} className="text-center py-8 text-gray-400">
                      No payments found
                    </TableCell>
                  </TableRow>
                ) : (
                  filteredPayments.map((payment) => (
                    <TableRow key={payment.id} className="border-gray-700 hover:bg-gray-800">
                      <TableCell className="py-4">
                        <div className="flex items-center space-x-3">
                          <Avatar className="w-10 h-10">
                            <AvatarImage src={payment.userAvatar} />
                            <AvatarFallback className="bg-gray-600">
                              {payment.userName.split(' ').map(n => n[0]).join('')}
                            </AvatarFallback>
                          </Avatar>
                          <span className="text-white font-medium">{payment.userName}</span>
                        </div>
                      </TableCell>
                      <TableCell className="text-gray-300">{payment.eventName}</TableCell>
                      <TableCell className={getStatusBadgeColor(payment.paymentStatus)}>
                      <b> {payment.paymentStatus}</b>  
                      </TableCell>
                      <TableCell className="text-right">
                        <div className="flex  space-x-0">
                          <Button
                            variant="ghost"
                            size="sm"
                            onClick={() => handleViewDetails(payment)}
                            className="text-blue-400 hover:text-blue-300 hover:bg-blue-900/20"
                          >
                            <Eye className="w-4 h-4" />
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

      <PaymentDetailsModal
        payment={selectedPayment}
        isOpen={showDetails}
        onClose={() => setShowDetails(false)}
      />
    </div>
  );
}