import { useState } from "react";
import { Header } from "@/components/header";
import { FriendsSidebar } from "@/components/friends-sidebar";
import { HeroSection } from "@/components/hero-section";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Badge } from "@/components/ui/badge";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import { Textarea } from "@/components/ui/textarea";
import { Calendar, Clock } from "lucide-react";
import { useIsMobile } from "@/hooks/use-mobile";

interface ReportsProps {
  onNotificationToggle?: () => void;
}

export default function Reports({ onNotificationToggle }: ReportsProps) {
  const [isMobileSidebarOpen, setIsMobileSidebarOpen] = useState(false);
  const [isFriendsSidebarOpen, setIsFriendsSidebarOpen] = useState(false);
  const [reportType, setReportType] = useState("");
  const [reason, setReason] = useState("");
  const [comments, setComments] = useState("");
  const [selectedDate, setSelectedDate] = useState("");
  const [selectedTime, setSelectedTime] = useState("");
  const isMobile = useIsMobile();
  const heroData = {
    date: "",
    title: "",
    subtitle: "Reports",
    backgroundImage:
      "https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&h=400",
  };
  const reportReasons = [
    { label: "Didn't show up", color: "text-red-400" },
    { label: "Fake price", color: "text-orange-400" },
    { label: "Inappropriate behavior", color: "text-yellow-400" },
  ];

  const handleSubmit = () => {
    console.log("Submit report:", { reportType, reason, comments });
    // Reset form
    setReportType("");
    setReason("");
    setComments("");
  };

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

      <div className="flex flex-col lg:flex-row bg-playli-primary">
        {/* Desktop Friends Sidebar */}
        <div className="hidden lg:block">
          <FriendsSidebar />
        </div>

        {/* Main Content */}
        <main className="flex-1 overflow-auto">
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

          <div className="card bg-playli-primary-dark p-3 m-3 rounded-lg ">
            <h2 className="text-xl font-semibold text-white font-poppins mb-6">
              Reports
            </h2>

            <div className="bg-playli-primary-dark rounded-lg p-6 border border-gray-700">
              <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                {/* Report Type */}
                <div>
                  <label className="block text-sm text-playli-secondary font-poppins mb-2">
                    Report Type
                  </label>
                  <Select value={reportType} onValueChange={setReportType}>
                    <SelectTrigger className="w-full bg-playli-secondary border-gray-600 text-white">
                      <SelectValue placeholder="Select" />
                    </SelectTrigger>
                    <SelectContent className="bg-playli-primary-dark border-gray-600 text-white">
                      <SelectItem value="no-show">Event </SelectItem>
                      <SelectItem value="fake-price">Organizer</SelectItem>
                    
                    </SelectContent>
                  </Select>
                </div>

                {/* Reason */}
                <div>
                  <label className="block text-sm text-playli-secondary font-poppins mb-2">
                    Reason
                  </label>
                  <Select value={reason} onValueChange={setReason}>
                    <SelectTrigger className="w-full bg-playli-secondary border-gray-600 text-white">
                      <SelectValue placeholder="Select" />
                    </SelectTrigger>
                    <SelectContent className="bg-playli-primary-dark border-gray-600 text-white">
                      <SelectItem value="no-show">Didn't show up</SelectItem>
                      <SelectItem value="fake-price">Fake price</SelectItem>
                      <SelectItem value="inappropriate">
                        Inappropriate behavior
                      </SelectItem>
                      <SelectItem value="spam">Spam</SelectItem>
                      <SelectItem value="other">Other</SelectItem>
                    </SelectContent>
                  </Select>
                </div>
              </div>

              {/* Comments */}
              <div className="mb-6">
                <label className="block text-sm text-playli-secondary font-poppins mb-2">
                  Comments
                </label>
                <Textarea
                  value={comments}
                  onChange={(e) => setComments(e.target.value)}
                  placeholder="Enter"
                  rows={4}
                  className="w-full bg-playli-primary-dark border-gray-600 text-white resize-none"
                />
              </div>

              {/* Submit Button */}
              <div className="flex justify-end">
                <Button
                  onClick={handleSubmit}
                  className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary font-medium px-8 py-2 rounded-lg transition-colors font-poppins"
                >
                  Submit
                </Button>
              </div>
            </div>
          </div>
        </main>
      </div>
    </div>
  );
}
