import { useState } from "react";
import { Link } from "wouter";
import { Button } from "@/components/ui/button";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import Logo from "../../../public/Logo.svg";
import logo from "../../assets/logo.png";

import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import {
  Popover,
  PopoverContent,
  PopoverTrigger,
} from "@/components/ui/popover";
import {
  Menu,
  Bell,
  ChevronDown,
  User,
  Settings,
  LogOut,
  Play,
} from "lucide-react";

interface HeaderProps {
  onMenuClick: () => void;
}

interface Notification {
  id: string;
  message: string;
  submessage: string;
  time: string;
  avatar: any;
  unread: boolean;
}

const mockNotifications: Notification[] = [
  {
    id: "1",
    avatar:
      "https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?w=100&h=100&fit=crop&crop=face",
    message: "New user registration",
    submessage: "Lorem ipsum is a dummy text",
    time: "2 minutes ago",
    unread: false,
  },
  {
    id: "2",
    avatar:
      "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face",
    message: "Payment received",
    submessage: "Lorem ipsum is a dummy text",
    time: "1 hour ago",
    unread: true,
  },
  {
    id: "3",
    avatar:
      "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face",
    message: "System maintenance scheduled",
    submessage: "Lorem ipsum is a dummy text",
    time: "3 hours ago",
    unread: true,
  },
];

export function Header({ onMenuClick }: HeaderProps) {
  const [notifications] = useState<Notification[]>(mockNotifications);

  const handleLogout = () => {
    // Handle logout logic here
    console.log("Logout clicked");
  };
  const [isNotificationOpen, setIsNotificationOpen] = useState(false);
  const [unreadCount, setUnreadCount] = useState(3); // Example unread count

  // Sample notification data
  // const notifications = [
  //   { id: 1, message: "New event scheduled: Team Match", time: "2h ago" },
  //   { id: 2, message: "Payment received for subscription", time: "1d ago" },
  //   { id: 3, message: "Update available for Playli app", time: "3d ago" },
  // ];
  return (
    <header
      className="h-150 flex items-center justify-between px-6 py-8 border-gray-700"
      style={{ backgroundColor: "#112032" }}
    >
      {/* Mobile Menu Button */}
      <Button
        variant="ghost"
        size="sm"
        className="lg:hidden p-2 text-white hover:bg-gray-700"
        onClick={onMenuClick}
      >
        <Menu className="w-5 h-5" />
      </Button>

      <div className="hidden lg:flex flex-1" />

      {/* Right Section */}
      <div className="flex items-center space-x-4">
        {/* Notifications */}
        {/* <Popover open={isNotificationOpen} onOpenChange={setIsNotificationOpen}>
          <PopoverTrigger asChild>
            <Button
              variant="ghost"
              size="sm"
              className="relative p-2 text-gray-400 hover:text-white hover:bg-gray-700"
            >
              <Bell className="w-5 h-5" />
              {unreadCount > 0 && (
                <span 
                  className="absolute -top-1 -right-1 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center notification-badge"
                  style={{ backgroundColor: '#F44336' }}
                >
                  {unreadCount}
                </span>
              )}
            </Button>
          </PopoverTrigger>
          <PopoverContent 
            className="w-80 border-gray-600"
            style={{ backgroundColor: '#112032' }}
          >
            <div className="p-4">
              <h3 className="font-semibold mb-3 text-white">
                Notifications
              </h3>
              <div className="space-y-3">
                {notifications.map((notification) => (
                  <div 
                    key={notification.id}
                    className="flex items-start space-x-3 p-2 hover:bg-gray-700 rounded cursor-pointer"
                  >
                    <div 
                      className="w-2 h-2 rounded-full mt-2"
                      style={{ backgroundColor: '#16DB65' }}
                    />
                    <div>
                      <p className="text-sm text-gray-200">
                        {notification.message}
                      </p>
                      <p className="text-xs text-gray-400">
                        {notification.time}
                      </p>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </PopoverContent>
        </Popover> */}
        <Popover open={isNotificationOpen} onOpenChange={setIsNotificationOpen}>
          <PopoverTrigger asChild>
            <Button
              variant="ghost"
              size="sm"
              className="relative p-2 text-gray-400 hover:text-white hover:bg-gray-700"
            >
              <Bell className="w-5 h-5" />
              {unreadCount > 0 && (
                <span
                  className="absolute -top-1 -right-1 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center notification-badge"
                  style={{ backgroundColor: "#F44336" }}
                >
                  {unreadCount}
                </span>
              )}
            </Button>
          </PopoverTrigger>
          <PopoverContent
            className="w-80 border-gray-600 rounded-lg shadow-lg"
            style={{ backgroundColor: "#112032" }}
          >
            <div className="">
              <h3 className="font-semibold mb-2 text-white text-lg">
                Notifications
              </h3>
              <p className="font-semibold mb-3 text-gray-600 text-sm">
                You have 4 unread notifications
              </p>
              <div className="space-y-3 max-h-60 overflow-y-auto">
                {notifications.length > 0 ? (
                  notifications.map((notification) => (
                    <div
                      key={notification.id}
                      className="flex items-start space-x-3 p-1  rounded-lg cursor-pointer transition-colors"
                    >
                      <Avatar className="w-10 h-10  ">
                        <AvatarImage src={notification.avatar} />
                      </Avatar>

                      <div>
                        <p className="text-sm text-gray-200">
                          {notification.message}
                        </p>
                        <p className="text-xs text-gray-400">
                          {notification.time}
                        </p>
                      </div>
                    </div>
                  ))
                ) : (
                  <p className="text-sm text-gray-400 text-center">
                    No new notifications
                  </p>
                )}
              </div>
              <hr className="text-gray-600 mt-3"/>
               <p className="font-semibold mb-3 text-white mt-2 text-center text-sm">
                View All
              </p>
              <hr/>
            </div>
          </PopoverContent>
        </Popover>
        {/* Profile */}
        <DropdownMenu>
          <DropdownMenuTrigger asChild>
            <Button
              variant="ghost"
              className="flex items-center space-x-2 p-2 text-white hover:bg-gray-700"
            >
              <Avatar className="w-12 h-12 rounded-full">
                <AvatarImage 
                  src="https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?w=100&h=100&fit=crop&crop=face"
                  alt="Josephin Water"
                />
                <AvatarFallback>JW</AvatarFallback>
              </Avatar>
              <span className="hidden sm:block font-medium">
                Josephin Water
              </span>
              <ChevronDown className="w-4 h-4" />
            </Button>
          </DropdownMenuTrigger>
          <DropdownMenuContent
            className="w-48 border-gray-600"
            style={{ backgroundColor: "#112032" }}
          >
            <Link href="/login">
              <DropdownMenuItem
                className=" text-red-400"
                onClick={handleLogout}
              >
                <LogOut className="w-4 h-4 mr-3" />
                Logout
              </DropdownMenuItem>
            </Link>
          </DropdownMenuContent>
        </DropdownMenu>
      </div>
    </header>
  );
}
