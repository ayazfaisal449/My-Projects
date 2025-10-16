import { useState } from "react";
import { Header } from "@/components/header";
import { FriendsSidebar } from "@/components/friends-sidebar";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Badge } from "@/components/ui/badge";
import { Search, Eye, CreditCard, DollarSign } from "lucide-react";

interface BoostedEventsProps {
  onNotificationToggle?: () => void;
}

export default function BoostedEvents({
  onNotificationToggle,
}: BoostedEventsProps) {
  const [searchQuery, setSearchQuery] = useState("");
  const [isFriendsSidebarOpen, setIsFriendsSidebarOpen] = useState(false);
  const [isMobileSidebarOpen, setIsMobileSidebarOpen] = useState(false);
  const [expandedCardIndex, setExpandedCardIndex] = useState<number | null>(
    null
  );

  const toggleCard = (index: number) => {
    setExpandedCardIndex((prev) => (prev === index ? null : index));
  };
  const heroData = {
    date: "",
    title: "",
    subtitle: "Boosted Events",
    backgroundImage:
      "https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&h=400",
  };
  const boostedEvents = [
    {
      id: "E - 1234",
      eventName: "Event 01",
      sportsType: "Football",
      eventDate: "01/06/2025",
      paymentMethod: "Credit Card",
      planName: "Light Plan",
      avatar:
        "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
    {
      id: "E - 1234",
      eventName: "Event 02",
      sportsType: "Basketball",
      eventDate: "02/06/2025",
      paymentMethod: "Paypal",
      planName: "Standard Plan",
      avatar:
        "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
    {
      id: "E - 1234",
      eventName: "Event 03",
      sportsType: "Tennis",
      eventDate: "03/06/2025",
      paymentMethod: "Credit Card",
      planName: "Pro Plan",
      avatar:
        "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
    {
      id: "E - 1234",
      eventName: "Event 04",
      sportsType: "Cricket",
      eventDate: "04/06/2025",
      paymentMethod: "Paypal",
      planName: "Standard Plan",
      avatar:
        "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
    {
      id: "E - 1234",
      eventName: "Event 05",
      sportsType: "Hockey",
      eventDate: "05/06/2025",
      paymentMethod: "Credit Card",
      planName: "Light Plan",
      avatar:
        "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
    {
      id: "E - 1234",
      eventName: "Event 06",
      sportsType: "Volleyball",
      eventDate: "06/06/2025",
      paymentMethod: "Paypal",
      planName: "Standard Plan",
      avatar:
        "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
    {
      id: "E - 1234",
      eventName: "Event 07",
      sportsType: "Cricket",
      eventDate: "07/06/2025",
      paymentMethod: "Credit Card",
      planName: "Pro Plan",
      avatar:
        "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
    {
      id: "E - 1234",
      eventName: "Event 08",
      sportsType: "Badminton",
      eventDate: "08/06/2025",
      paymentMethod: "Paypal",
      planName: "Pro Plan",
      avatar:
        "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
    {
      id: "E - 1234",
      eventName: "Event 09",
      sportsType: "Football",
      eventDate: "09/06/2025",
      paymentMethod: "Credit Card",
      planName: "Light Plan",
      avatar:
        "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
    {
      id: "E - 1234",
      eventName: "Event 10",
      sportsType: "Basketball",
      eventDate: "10/06/2025",
      paymentMethod: "Paypal",
      planName: "Standard Plan",
      avatar:
        "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
  ];

  const getPlanColor = (planName: string) => {
    switch (planName) {
      case "Light Plan":
        return " text-blue-400";
      case "Standard Plan":
        return " text-yellow-400";
      case "Pro Plan":
        return " text-playli-accent";
      default:
        return " text-gray-200";
    }
  };

  const filteredEvents = boostedEvents.filter(
    (event) =>
      event.eventName.toLowerCase().includes(searchQuery.toLowerCase()) ||
      event.sportsType.toLowerCase().includes(searchQuery.toLowerCase())
  );

  return (
    <div className="min-h-screen bg-playli-primary-dark pb-16 md:pb-0">
      <Header
        onMobileMenuToggle={() => setIsMobileSidebarOpen(!isMobileSidebarOpen)}
        onFriendsToggle={() => setIsFriendsSidebarOpen(!isFriendsSidebarOpen)}
        showFriendsToggle={true}
      />

      {/* Mobile Friends Sidebar */}
      <FriendsSidebar
        isOpen={isFriendsSidebarOpen}
        onClose={() => setIsFriendsSidebarOpen(false)}
        isMobile={true}
      />

      <div className="flex flex-col lg:flex-row">
        {/* Desktop Friends Sidebar */}
        <div className="hidden lg:block">
          <FriendsSidebar />
        </div>

        {/* Main Content */}
        <main className="flex-1 overflow-auto bg-playli-primary">
          {/* Hero Section */}
          <div
            className="relative h-48 bg-cover bg-center mb-6 m-3 rounded-lg"
            style={{ backgroundImage: `url(${heroData.backgroundImage})` }}
          >
            <div className="absolute inset-0 bg-gradient-to-r from-black/60 to-black/30 rounded-lg" />
            <div className="relative z-10 p-6 flex flex-col justify-center h-full">
              <div>
                {/* <div className="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1 text-sm font-medium mb-3 inline-block text-white font-poppins">
                  {heroData.date}
                </div> */}

                <h1 className="text-2xl font-bold text-white font-poppins mb-1">
                  {heroData.title}
                </h1>
                <p className="text-lg text-white/90 font-poppins">
                  {heroData.subtitle}
                </p>
              </div>
            </div>
          </div>

          {/* Content Area */}
          <div className="card bg-playli-primary-dark p-3 m-3 rounded-lg">
            <div className="flex justify-between items-center mb-6 flex-wrap gap-2">
              <h2 className="text-xl font-semibold text-white font-poppins">
                Boosted Events
              </h2>
              <div className="relative">
                <Input
                  type="text"
                  placeholder="Search here..."
                  value={searchQuery}
                  onChange={(e) => setSearchQuery(e.target.value)}
                  className="bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-2 pl-10 text-sm focus:border-playli-accent focus:outline-none w-64 text-white placeholder:text-playli-secondary"
                />
                <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-playli-secondary h-4 w-4" />
              </div>
            </div>

            {/* ✅ Desktop Table */}
            <div className="bg-playli-primary-dark rounded-lg border border-gray-700 overflow-hidden hidden md:block">
              <div className="overflow-x-auto">
                <table className="w-full">
                  <thead className="bg-green-500/20 border-b border-gray-700">
                    <tr>
                      <th className="text-left p-4 text-sm font-medium text-playli-secondary font-poppins">
                        Event ID
                      </th>
                      <th className="text-left p-4 text-sm font-medium text-playli-secondary font-poppins">
                        Event Name
                      </th>
                      <th className="text-left p-4 text-sm font-medium text-playli-secondary font-poppins">
                        Sports Type
                      </th>
                      <th className="text-left p-4 text-sm font-medium text-playli-secondary font-poppins">
                        Event Date
                      </th>
                      <th className="text-left p-4 text-sm font-medium text-playli-secondary font-poppins">
                        Payment Method
                      </th>
                      <th className="text-left p-4 text-sm font-medium text-playli-secondary font-poppins">
                        Plan Name
                      </th>
                      <th className="text-left p-4 text-sm font-medium text-playli-secondary font-poppins">
                        Action
                      </th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-gray-700">
                    {filteredEvents.map((event, index) => (
                      <tr
                        key={index}
                        className="hover:bg-playli-primary-dark/50 transition-colors"
                      >
                        <td className="p-4 text-sm text-white font-poppins">
                          {event.id}
                        </td>
                        <td className="p-4 text-sm text-white font-poppins">
                          {event.eventName}
                        </td>
                        <td className="p-4 text-sm text-white font-poppins">
                          {event.sportsType}
                        </td>
                        <td className="p-4 text-sm text-white font-poppins">
                          {event.eventDate}
                        </td>
                        <td className="p-4">
                          <div className="flex items-center space-x-2">
                            <img
                              src={event.avatar}
                              alt="Payment"
                              className="w-9 h-9 rounded-lg"
                            />
                            <span className="text-sm text-white font-poppins">
                              {event.paymentMethod}
                            </span>
                          </div>
                        </td>
                        <td className="p-4">
                          <b
                            className={`text-xs px-3 py-1 ${getPlanColor(
                              event.planName
                            )} border-none font-poppins`}
                          >
                            {event.planName}
                          </b>
                        </td>
                        <td className="p-4">
                          <Button
                            variant="ghost"
                            size="sm"
                            className="text-blue-500 hover:text-white hover:bg-gray-700"
                          >
                            <Eye className="h-4 w-4" />
                          </Button>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>

            {/* ✅ Mobile Card View */}
            <div className="md:hidden space-y-4">
              {filteredEvents.map((event, index) => {
                const isExpanded = expandedCardIndex === index;
                return (
                  // <div
                  //   key={index}
                  //   className="bg-playli-primary-dark  items-center   border border-gray-700 p-4 rounded-lg space-y-2 shadow cursor-pointer transition-all duration-300"
                  //   onClick={() => toggleCard(index)}
                  // >
                  //   {/* Minimal info */}
                  //   <div className="flex justify-between items-center">
                  //     <div>
                  //       <p className="text-xs text-playli-secondary">
                  //         Event Name
                  //       </p>
                  //       <p className="text-white">{event.eventName}</p>
                  //     </div>
                  //     <div>
                  //       <p className="text-xs text-playli-secondary">
                  //         Sports Type
                  //       </p>
                  //       <p className="text-white">{event.sportsType}</p>
                  //     </div>
                  //     <div>
                  //       <p className="text-xs text-playli-secondary">
                  //         Event Date
                  //       </p>
                  //       <p className="text-white">{event.eventDate}</p>
                  //     </div>
                  //      <button
                  //           className="text-blue-500 hover:text-white"
                  //           onClick={(e) => {
                  //             e.stopPropagation(); // prevent card collapse on button click
                  //             console.log("View clicked for", event.id);
                  //           }}
                  //         >
                  //           <Eye className="h-5 w-5" />
                  //         </button>
                  //   </div>
                  //   {/* ✅ Expanded info */}
                  //   {isExpanded && (
                  //     <>
                  //       <div className="flex justify-between items-center py-2">
                  //         <div>
                  //           <p className="text-xs text-playli-secondary">
                  //             Event ID
                  //           </p>
                  //           <p className="text-white font-semibold">
                  //             {event.id}
                  //           </p>
                  //         </div>

                  //       </div>

                  //       <div className="flex items-center space-x-2 py-2">
                  //         <img
                  //           src={event.avatar}
                  //           alt="Payment"
                  //           className="w-8 h-8 rounded-md"
                  //         />
                  //         <span className="text-sm text-white">
                  //           {event.paymentMethod}
                  //         </span>
                  //       </div>

                  //       <div>
                  //         <p className="text-xs text-playli-secondary">Plan</p>
                  //         <p
                  //           className={`font-semibold ${getPlanColor(
                  //             event.planName
                  //           )}`}
                  //         >
                  //           {event.planName}
                  //         </p>
                  //       </div>
                  //     </>
                  //   )}
                  // </div>
                  <div className="bg-[#0C1C2E] rounded-2xl p-4  border border-gray-600  shadow-md flex justify-between items-start max-w-md mx-auto text-white">
                    {/* Left Side: ID, Name, Sport Type, Payment */}
                    <div className="space-y-2">
                      <div>
                        <p className="text-sm font-semibold"> {event.id}</p>
                        <p className="text-white font-bold text-lg">
                          {event.eventName}
                        </p>
                      </div>

                      <p className="text-sm text-gray-400">
                        Type:{" "}
                        <span className="text-white">{event.sportsType}</span>
                      </p>

                      <div className="flex items-center space-x-2 pt-1">
                        <img
                          src={event.avatar}
                          alt="Payment"
                          className="w-6 h-6 rounded-md object-cover"
                        />
                        <span className="text-base text-gray-300 font-medium">
                          {event.paymentMethod}
                        </span>
                      </div>
                    </div>

                    {/* Right Side: Plan + Date */}
                    <div className="flex flex-col items-end justify-between h-full space-y-2">
                      <span
                        className={`font-semibold  ${getPlanColor(
                          event.planName
                        )}`}
                      >
                        {event.planName}
                      </span>
                      <span className="text-gray-400 text-sm font-semibold mt-auto">
                        {event.eventDate}
                      </span>
                    </div>
                  </div>
                );
              })}
            </div>
          </div>

          {/* No events fallback */}
          {/* {filteredEvents.length === 0 && (
    <div className="text-center py-12">
      <div className="text-playli-secondary text-lg font-poppins">No boosted events found</div>
    </div>
  )}
</div> */}
        </main>
      </div>
    </div>
  );
}
