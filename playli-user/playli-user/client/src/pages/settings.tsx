import { useState, useRef } from "react";
import { Header } from "@/components/header";
import { FriendsSidebar } from "@/components/friends-sidebar";
import { Button } from "@/components/ui/button";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import { useIsMobile } from "@/hooks/use-mobile";
import {
  User,
  Lock,
  CreditCard,
  Trophy,
  Shield,
  LogOut,
  Camera,
} from "lucide-react";
import { ProfileInformation } from "@/components/profile-information";
import { UpdatePassword } from "@/components/update-password";
import { UpdatePaymentMethod } from "@/components/update-payment-method";
import { SportsTypeManagement } from "@/components/sports-type-management";
import { RoleManagement } from "@/components/role-management";
import { Analytics } from "@/components/analytics";

interface SettingsProps {
  onNotificationToggle?: () => void;
}

export default function Settings({ onNotificationToggle }: SettingsProps) {
  const [activeView, setActiveView] = useState("profile");
  const [isFriendsSidebarOpen, setIsFriendsSidebarOpen] = useState(false);
  const isMobile = useIsMobile();
  const [isMobileSidebarOpen, setIsMobileSidebarOpen] = useState(false);

  const handleFriendsToggle = () => {
    setIsFriendsSidebarOpen(!isFriendsSidebarOpen);
  };

  const settingsMenuItems = [
    { id: "profile", label: "Profile Information", icon: User },
    { id: "password", label: "Update Password", icon: Lock },
    { id: "payment", label: "Update Payment Method", icon: CreditCard },
    { id: "sports", label: "Sports Type", icon: Trophy },
     { id: "analytics", label: "Analytics", icon: Trophy },
  ];

  const currentUser = {
    name: "Josephin Water",
    email: "josephin@gmail.com",
    avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50",
    fullName: "Josephin Water",
    gender: "Female",
    skillsLevel: "Lorem ipsum",
    age: 25,
    sportsType: "Lorem",
    address: "1890 Liberade Light Suite 872",
    city: "Paris",
    state: "France",
    zipcode: "0000",
    rating: 4
  };
  const fileInputRef = useRef<HTMLInputElement>(null);
  const [previewUrl, setPreviewUrl] = useState<string | null>(null);

  const handleButtonClick = () => {
    fileInputRef.current?.click();
  };

  const handleFileChange = (event: React.ChangeEvent<HTMLInputElement>) => {
    const file = event.target.files?.[0];
    if (file) {
      const preview = URL.createObjectURL(file);
      setPreviewUrl(preview);
    }
  };
  const renderActiveView = () => {
    switch (activeView) {
      case "profile":
        return <ProfileInformation user={currentUser} />;
      case "password":
        return <UpdatePassword />;
      case "payment":
        return <UpdatePaymentMethod />;
      case "sports":
        return <SportsTypeManagement />;
      case "analytics":
        return <Analytics />;
      default:
        return <ProfileInformation user={currentUser} />;
    }
  };

  return (
    <div className="min-h-screen bg-playli-secondary pb-16 md:pb-0">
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

        <div className="flex-1 flex flex-col lg:flex-row overflow-hidden bg-playli-primary ">
          {/* Settings Sidebar */}
          <div className="w-full lg:w-80 bg-playli-primary-dark m-3 rounded-lg border-b lg:border-b-0 lg:border-r border-gray-700 p-4 lg:p-6">
            <h2 className="text-lg lg:text-xl font-semibold text-white mb-4 lg:mb-6 font-poppins">
              Settings
            </h2>

            {/* User Profile Card - Mobile optimized */}
            <Card className="bg-playli-secondary border-0 mb-4 lg:mb-6">
              <CardContent className="p-4 lg:p-6 text-center">
                <div className="relative mb-3 lg:mb-4">
                  <div className="relative inline-block">
                    <Avatar className="w-20 h-23 mx-auto rounded-full">
                      <AvatarImage
                        className="rounded"
                        src={
                          currentUser?.avatar ||
                          "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50"
                        }
                        alt={currentUser?.fullName || "User"}
                      />
                      <AvatarFallback>
                        {currentUser?.fullName
                          ?.split(" ")
                          .map((n) => n[0])
                          .join("") || "JW"}
                      </AvatarFallback>
                    </Avatar>

                    {/* Hidden file input */}
                    <input
                      type="file"
                      accept="image/*"
                      ref={fileInputRef}
                      onChange={handleFileChange}
                      className="hidden"
                    />

                    <Button
                      size="sm"
                      onClick={handleButtonClick}
                      className="absolute bottom-0 right-0 bg-playli-accent hover:bg-playli-accent/90 text-white rounded-full w-6 h-6 p-0"
                    >
                      <Camera className="w-3 h-3" />
                    </Button>
                  </div>
                  {/* <Avatar className="w-16 h-16 lg:w-24 lg:h-24 mx-auto">
                    <AvatarImage src={currentUser.avatar} alt={currentUser.name} />
                    <AvatarFallback className="bg-playli-accent text-playli-primary text-lg lg:text-xl">
                      {currentUser.name.split(' ').map(n => n[0]).join('')}
                    </AvatarFallback>
                  </Avatar>
                  <div className="absolute -bottom-1 -right-1 lg:-bottom-2 lg:-right-2 w-6 h-6 lg:w-8 lg:h-8 bg-playli-accent rounded-full flex items-center justify-center cursor-pointer hover:bg-playli-accent/80 transition-colors">
                    <Camera className="w-3 h-3 lg:w-4 lg:h-4 text-playli-primary" />
                  </div> */}
                  <div className="mt-2 text-center">
  <p className="text-sm text-gray-300">Rating</p>
  <div className="flex justify-center items-center gap-1 mt-1">
    {[...Array(5)].map((_, i) => (
      <svg
        key={i}
        xmlns="http://www.w3.org/2000/svg"
        fill={i < currentUser.rating ? "#FFD700" : "none"}
        viewBox="0 0 24 24"
        stroke="#FFD700"
        strokeWidth={1.5}
        className="w-4 h-4"
      >
        <path
          strokeLinecap="round"
          strokeLinejoin="round"
          d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"
        />
      </svg>
    ))}
  </div>
</div>

                </div>
                <h3 className="text-base lg:text-lg font-semibold text-white mb-1 font-poppins">
                  {currentUser.name}
                </h3>
                <p className="text-xs lg:text-sm text-playli-secondary">
                  {currentUser.email}
                </p>
              </CardContent>
            </Card>

            {/* Settings Menu - Mobile responsive */}
            <div className="grid grid-cols-1 gap-2 lg:space-y-2">
              {settingsMenuItems.map((item) => {
                const Icon = item.icon;
                const isActive = activeView === item.id;

                return (
                  <Button
                    key={item.id}
                    variant="ghost"
                    className={`w-full justify-start p-3 lg:p-4 rounded-lg transition-colors ${
                      isActive
                        ? "bg-playli-accent text-playli-primary"
                        : "text-playli-secondary hover:text-white hover:bg-gray-700"
                    }`}
                    onClick={() => setActiveView(item.id)}
                  >
                    <Icon className="w-4 h-4 lg:w-5 lg:h-5 mr-2 lg:mr-3 flex-shrink-0" />
                    <span className="font-poppins text-sm lg:text-base truncate">
                      {item.label}
                    </span>
                  </Button>
                );
              })}
            </div>
          </div>

          {/* Main Content */}
          <div className="flex-1 p-4 lg:p-6 overflow-auto">
            {renderActiveView()}
          </div>
        </div>
      </div>
    </div>
  );
}
