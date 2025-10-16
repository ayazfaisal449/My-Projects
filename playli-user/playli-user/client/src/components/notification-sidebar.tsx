import { useState } from "react";
import { X, Check } from "lucide-react";
import { Button } from "@/components/ui/button";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";

interface NotificationSidebarProps {
  isOpen: boolean;
  onClose: () => void;
}

export function NotificationSidebar({ isOpen, onClose }: NotificationSidebarProps) {
  const notifications = [
    {
      id: 1,
      user: "Marilyn Holmes",
      message: "Lorem ipsum is a dummy text",
      time: "07 May 2025",
      avatar: "https://images.unsplash.com/photo-1494790108755-2616b612b44b?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100",
      isNew: true
    },
    {
      id: 2,
      user: "Megan Marshall",
      message: "Lorem ipsum is a dummy text",
      time: "07 May 2025",
      avatar: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100",
      isNew: false
    },
    {
      id: 3,
      user: "Martha Hoffman",
      message: "Lorem ipsum is a dummy text",
      time: "07 May 2025",
      avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100",
      isNew: true
    },
    {
      id: 4,
      user: "Tom Wood",
      message: "Lorem ipsum is a dummy text",
      time: "07 May 2025",
      avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100",
      isNew: false
    },
    {
      id: 5,
      user: "Kyle Bradley",
      message: "Lorem ipsum is a dummy text",
      time: "07 May 2025",
      avatar: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100",
      isNew: false
    }
  ];

  if (!isOpen) return null;

  return (
    <>
      {/* Backdrop */}
      <div 
        className="fixed inset-0 bg-black/50 z-40"
        onClick={onClose}
      />
      
      {/* Sidebar */}
      <div className="fixed top-0 left-0 h-full w-80 bg-playli-primary border-r border-gray-700 z-50 transform transition-transform duration-300 ease-in-out">
        <div className="flex items-center justify-between p-4 border-b border-gray-700">
          <div>
            <h2 className="text-lg font-semibold text-white font-poppins">Notifications</h2>
            <p className="text-sm text-playli-secondary font-poppins">You have 4 unread notifications</p>
          </div>
          <Button
            variant="ghost"
            size="sm"
            onClick={onClose}
            className="text-playli-secondary hover:text-white"
          >
            <X className="h-5 w-5" />
          </Button>
        </div>

        <div className="p-4">
          <div className="flex items-center justify-between mb-4">
            <span className="text-sm font-medium text-white font-poppins">NEW</span>
            <Button variant="ghost" size="sm" className="text-playli-secondary hover:text-white">
              <Check className="h-4 w-4" />
            </Button>
          </div>

          <div className="space-y-4">
            {notifications.map((notification) => (
              <div 
                key={notification.id}
                className="flex items-start space-x-3 p-3 rounded-lg hover:bg-playli-primary-dark transition-colors cursor-pointer relative"
              >
                <Avatar className="w-10 h-10 flex-shrink-0">
                  <AvatarImage src={notification.avatar} alt={notification.user} />
                  <AvatarFallback>{notification.user.split(' ').map(n => n[0]).join('')}</AvatarFallback>
                </Avatar>
                
                <div className="flex-1 min-w-0">
                  <div className="flex items-center justify-between mb-1">
                    <h4 className="text-sm font-medium text-white font-poppins truncate">
                      {notification.user}
                    </h4>
                    <span className="text-xs text-playli-secondary font-poppins">
                      {notification.time}
                    </span>
                  </div>
                  <p className="text-xs text-playli-secondary font-poppins">
                    {notification.message}
                  </p>
                </div>
                
                {notification.isNew && (
                  <div className="absolute right-2 top-1/2 transform -translate-y-1/2 w-2 h-2 bg-playli-accent rounded-full"></div>
                )}
              </div>
            ))}
          </div>

          <div className="mt-6 text-center">
            <Button 
              variant="ghost" 
              className="text-playli-accent hover:text-playli-accent/90 font-poppins"
            >
              View All
            </Button>
          </div>
        </div>

        <div className="absolute bottom-4 left-4 text-xs text-playli-secondary font-poppins">
          19:00
        </div>
      </div>
    </>
  );
}