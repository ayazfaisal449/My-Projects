import { useState, useMemo } from "react";
import { Link, useLocation } from "wouter";
import { Button } from "@/components/ui/button";
import {
  Tooltip,
  TooltipContent,
  TooltipTrigger,
} from "@/components/ui/tooltip";
import {
  Popover,
  PopoverContent,
  PopoverTrigger,
} from "@/components/ui/popover";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import logo from "../assets/Logo.svg";
import {
  LayoutDashboard,
  MessageCircle,
  BarChart3,
  Calendar,
  Bell,
  Menu,
  Play,
  Users,
  UserCheck,
  Zap,
  User,
  Settings as SettingsIcon,
  LogOut,
  ChevronDown,
  X,
} from "lucide-react";
import { currentUser } from "@/lib/data";
import { Module } from "@/lib/types";

interface HeaderProps {
  onMobileMenuToggle?: () => void;
  onFriendsToggle?: () => void;
  showFriendsToggle?: boolean;
}

export function Header({
  onMobileMenuToggle,
  onFriendsToggle,
  showFriendsToggle = false,
}: HeaderProps) {
  const [location] = useLocation();
  const [isNotificationOpen, setIsNotificationOpen] = useState(false);
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);

  const getModuleFromPath = (path: string): Module => {
    if (path.includes("/chat")) return "chat";
    if (path.includes("/reports")) return "reports";
    if (path.includes("/event-management")) return "event-management";
    if (path.includes("/notifications")) return "notifications";
    if (path.includes("/team-management")) return "team-management";
    if (path.includes("/boosted-events")) return "boosted-events";
    if (path.includes("/user-management")) return "user-management";
    if (path.includes("/settings")) return "settings";
    return "dashboard";
  };

  const activeModule = useMemo(() => getModuleFromPath(location), [location]);

  const modules = useMemo(
    () => [
      {
        id: "dashboard" as Module,
        icon: LayoutDashboard,
        label: "Dashboard",
        path: "/dashboard",
      },
      {
        id: "event-management" as Module,
        icon: Calendar,
        label: "Event Management",
        path: "/event-management",
      },
      {
        id: "team-management" as Module,
        icon: UserCheck,
        label: "Team Management",
        path: "/team-management",
      },
      {
        id: "boosted-events" as Module,
        icon: Zap,
        label: "Boosted Events",
        path: "/boosted-events",
      },
      {
        id: "user-management" as Module,
        icon: User,
        label: "Users",
        path: "/user-management",
      },
      {
        id: "reports" as Module,
        icon: BarChart3,
        label: "Reports",
        path: "/reports",
      },
      {
        id: "chat" as Module,
        icon: MessageCircle,
        label: "Chat",
        path: "/chat",
      },

      {
        id: "notifications" as Module,
        icon: Bell,
        label: "Notifications",
        path: "/notifications",
      },
      {
        id: "settings" as Module,
        icon: SettingsIcon,
        label: "Settings",
        path: "/settings",
      },
    ],
    []
  );

  return (
    <header
      className=" border-b border-gray-700 px-2 sm:px-4 py-3 sticky top-0 z-50"
      style={{ backgroundColor: "#112032 !important" }}
    >
      <div className="flex items-center justify-between"   style={{ backgroundColor: "#112032 !important" }}>
        {/* Logo */}
        <Link href="/dashboard">
          <div className="flex items-center space-x-2 cursor-pointer">
            <div className="flex flex-col">
              <span className="text-lg sm:text-xl font-semibold text-white font-poppins">
                {" "}
                <img src={logo} alt="Playli for Logo" className="h-14 w-" />
              </span>
            </div>
          </div>
        </Link>

        {/* Right Side Actions */}
        <div className="flex items-center space-x-1 sm:space-x-2">
          {/* Desktop Navigation */}
          <div className="hidden lg:flex items-center space-x-2">
            {modules
              .filter((m) => m.id !== "notifications" && m.id !== "settings")
              .map((module) => {
                const Icon = module.icon;
                const isActive = activeModule === module.id;

                return (
                  <Tooltip key={module.id}>
                    <TooltipTrigger asChild>
                      <Link href={module.path}>
                        <Button
                          variant="ghost"
                          size="sm"
                          className={`p-2 rounded-lg transition-colors ${
                            isActive
                              ? "bg-playli-accent/20 text-playli-accent"
                              : "text-playli-secondary hover:text-white hover:bg-gray-700"
                          }`}
                        >
                          <Icon className="h-4 w-4" />
                        </Button>
                      </Link>
                    </TooltipTrigger>
                    <TooltipContent>
                      <p>{module.label}</p>
                    </TooltipContent>
                  </Tooltip>
                );
              })}
          </div>
          {/* Notifications with Popover */}
          <Popover
            open={isNotificationOpen}
            onOpenChange={setIsNotificationOpen}
          >
            <PopoverTrigger asChild>
              <Button
                variant="ghost"
                size="sm"
                className="p-2 rounded-lg transition-colors text-playli-secondary hover:text-white hover:bg-gray-700 relative"
              >
                <Bell className="h-4 w-4 sm:h-5 sm:w-5" />
                <span className="absolute -top-0 -right-0 w-4 h-4 bg-red-500 rounded-full text-xs flex items-center justify-center text-white">
                  4
                </span>
              </Button>
            </PopoverTrigger>
            <PopoverContent
              className="w-80 bg-playli-primary-dark border-gray-600 mr-4"
              align="end"
            >
              <div className="space-y-4">
                <h3 className="font-semibold text-white">Notifications</h3>
                <div className="space-y-3 max-h-96 overflow-y-auto">
                  <div className="flex items-start space-x-3 p-3 bg-playli-primary rounded-lg">
                    <div className="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                      <Calendar className="h-4 w-4 text-white" />
                    </div>
                    <div className="flex-1">
                      <p className="text-sm text-white font-medium">
                        New Event Invitation
                      </p>
                      <p className="text-xs text-playli-secondary">
                        Football match on Sunday
                      </p>
                      <span className="text-xs text-playli-secondary">
                        2 hours ago
                      </span>
                    </div>
                  </div>
                  <div className="flex items-start space-x-3 p-3 bg-playli-primary rounded-lg">
                    <div className="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                      <Users className="h-4 w-4 text-white" />
                    </div>
                    <div className="flex-1">
                      <p className="text-sm text-white font-medium">
                        Team Update
                      </p>
                      <p className="text-xs text-playli-secondary">
                        New player joined Thunder Strikers
                      </p>
                      <span className="text-xs text-playli-secondary">
                        5 hours ago
                      </span>
                    </div>
                  </div>
                </div>
                <Button
                  className="w-full bg-playli-accent hover:bg-playli-accent/90 text-playli-primary"
                  onClick={() => setIsNotificationOpen(false)}
                >
                  View All Notifications
                </Button>
              </div>
            </PopoverContent>
          </Popover>

          {/* User Profile */}
          <Popover>
            <PopoverTrigger asChild>
              <Button
                variant="ghost"
                className="flex items-center space-x-1 sm:space-x-2 p-2 rounded-lg text-playli-secondary hover:text-white hover:bg-gray-700"
              >
                <Avatar className="w-6 h-6 sm:w-8 sm:h-8">
                  <AvatarImage
                    src={currentUser.avatar}
                    alt={currentUser.name}
                  />
                  <AvatarFallback className="bg-playli-accent text-playli-primary text-xs sm:text-sm">
                    JW
                  </AvatarFallback>
                </Avatar>
                <div className="hidden md:block text-left">
                  <div className="text-sm font-medium text-white">
                    {currentUser.name}
                  </div>
                  <div className="text-xs text-playli-accent">Online</div>
                </div>
                <ChevronDown className="h-3 w-3 sm:h-4 sm:w-4" />
              </Button>
            </PopoverTrigger>
            <PopoverContent
              className="w-48 bg-playli-primary-dark border-gray-700 p-2"
              align="end"
            >
              <div className="space-y-1">
                <Link href="/settings">
                  <Button
                    variant="ghost"
                    className="w-full justify-start p-2 text-sm text-white hover:bg-gray-700"
                  >
                    <SettingsIcon className="h-4 w-4 mr-2" />
                    Settings
                  </Button>
                </Link>
                <Link href="/login">
                  <Button
                    variant="ghost"
                    className="w-full justify-start p-2 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10"
                    onClick={() => console.log("Logout")}
                  >
                    <LogOut className="h-4 w-4 mr-2" />
                    Logout
                  </Button>
                </Link>
              </div>
            </PopoverContent>
          </Popover>

          {/* Mobile Friends Menu Button */}
          <Button
            variant="ghost"
            size="sm"
            onClick={() => {
              if (showFriendsToggle) {
                onFriendsToggle?.();
              }
            }}
            className="lg:hidden p-2 rounded-lg transition-colors text-playli-secondary hover:text-white hover:bg-gray-700"
          >
            <Menu className="h-4 w-4 sm:h-5 sm:w-5" />
          </Button>
        </div>
      </div>
    </header>
  );
}
