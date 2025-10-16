import { useState } from "react";
import { Link, useLocation } from "wouter";
import { Button } from "@/components/ui/button";
import { Tooltip, TooltipContent, TooltipTrigger } from "@/components/ui/tooltip";
import { Popover, PopoverContent, PopoverTrigger } from "@/components/ui/popover";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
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
  ChevronDown
} from "lucide-react";
import { currentUser } from "@/lib/data";
import { Module } from "@/lib/types";
import { NotificationSidebar } from "./notification-sidebar";
import { FriendsSidebar } from "./friends-sidebar";

interface HeaderProps {
  onMobileMenuToggle?: () => void;
  onNotificationToggle?: () => void;
  onFriendsToggle?: () => void;
  showFriendsToggle?: boolean;
}

export function Header({ onMobileMenuToggle, onNotificationToggle, onFriendsToggle, showFriendsToggle = false }: HeaderProps) {
  const [location] = useLocation();
  const [isNotificationOpen, setIsNotificationOpen] = useState(false);
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  
  const getModuleFromPath = (path: string): Module => {
    if (path.includes('/chat')) return 'chat';
    if (path.includes('/reports')) return 'reports';
    if (path.includes('/event-management')) return 'event-management';
    if (path.includes('/notifications')) return 'notifications';
    if (path.includes('/team-management')) return 'team-management';
    if (path.includes('/boosted-events')) return 'boosted-events';
    if (path.includes('/user-management')) return 'user-management';
    if (path.includes('/settings')) return 'settings';
    return 'dashboard';
  };

  const activeModule = getModuleFromPath(location);

  const modules = [
    { 
      id: 'dashboard' as Module, 
      icon: LayoutDashboard, 
      label: 'Dashboard', 
      path: '/dashboard' 
    },
    { 
      id: 'chat' as Module, 
      icon: MessageCircle, 
      label: 'Chat', 
      path: '/chat' 
    },
    { 
      id: 'reports' as Module, 
      icon: BarChart3, 
      label: 'Reports', 
      path: '/reports' 
    },
    { 
      id: 'event-management' as Module, 
      icon: Calendar, 
      label: 'Event Management', 
      path: '/event-management' 
    },
    { 
      id: 'team-management' as Module, 
      icon: UserCheck, 
      label: 'Team Management', 
      path: '/team-management' 
    },
    { 
      id: 'boosted-events' as Module, 
      icon: Zap, 
      label: 'Boosted Events', 
      path: '/boosted-events' 
    },
    { 
      id: 'user-management' as Module, 
      icon: User, 
      label: 'User Management', 
      path: '/user-management' 
    },
    { 
      id: 'notifications' as Module, 
      icon: Bell, 
      label: 'Notifications', 
      path: '/notifications' 
    },
    { 
      id: 'settings' as Module, 
      icon: SettingsIcon, 
      label: 'Settings', 
      path: '/settings' 
    },
  ];

  return (
    <header className="bg-playli-primary border-b border-gray-700 px-4 py-3 sticky top-0 z-50">
      <div className="flex items-center justify-between">
        {/* Logo */}
        <Link href="/dashboard">
          <div className="flex items-center space-x-2 cursor-pointer">
            <div className="w-8 h-8 bg-playli-accent rounded flex items-center justify-center">
              <Play className="h-4 w-4 text-playli-primary fill-current" />
            </div>
            <div className="flex flex-col">
              <span className="text-xl font-semibold text-white font-poppins">Playli</span>
              <span className="text-xs text-playli-secondary -mt-1">Live Play. Betting</span>
            </div>
          </div>
        </Link>

        {/* Module Navigation */}
        <div className="hidden md:flex items-center space-x-4">
          {modules.filter(m => m.id !== 'notifications' && m.id !== 'settings').map((module) => {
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
                          ? 'bg-playli-accent/20 text-playli-accent' 
                          : 'text-playli-secondary hover:text-white hover:bg-gray-700'
                      }`}
                    >
                      <Icon className="h-5 w-5" />
                    </Button>
                  </Link>
                </TooltipTrigger>
                <TooltipContent>
                  <p>{module.label}</p>
                </TooltipContent>
              </Tooltip>
            );
          })}

          {/* Notifications Button */}
          <Tooltip>
            <TooltipTrigger asChild>
              <Button
                variant="ghost"
                size="sm"
                onClick={onNotificationToggle}
                className="p-2 rounded-lg transition-colors text-playli-secondary hover:text-white hover:bg-gray-700 relative"
              >
                <Bell className="h-5 w-5" />
                <span className="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full text-xs flex items-center justify-center text-white">
                  4
                </span>
              </Button>
            </TooltipTrigger>
            <TooltipContent>
              <p>Notifications</p>
            </TooltipContent>
          </Tooltip>

          {/* Friends Toggle - Only show for dashboard and event-management */}
          {showFriendsToggle && onFriendsToggle && (
            <Tooltip>
              <TooltipTrigger asChild>
                <Button
                  variant="ghost"
                  size="sm"
                  onClick={onFriendsToggle}
                  className="lg:hidden p-2 rounded-lg transition-colors text-playli-secondary hover:text-white hover:bg-gray-700"
                >
                  <Users className="h-5 w-5" />
                </Button>
              </TooltipTrigger>
              <TooltipContent>
                <p>Friends</p>
              </TooltipContent>
            </Tooltip>
          )}

          {/* User Profile with Logout */}
          <Popover>
            <PopoverTrigger asChild>
              <Button
                variant="ghost"
                className="flex items-center space-x-2 p-2 rounded-lg text-playli-secondary hover:text-white hover:bg-gray-700"
              >
                <Avatar className="w-8 h-8">
                  <AvatarImage src={currentUser.avatar} alt={currentUser.name} />
                  <AvatarFallback className="bg-playli-accent text-playli-primary text-sm">
                    JW
                  </AvatarFallback>
                </Avatar>
                <div className="hidden lg:block text-left">
                  <div className="text-sm font-medium text-white">{currentUser.name}</div>
                  <div className="text-xs text-playli-accent">{currentUser.status}</div>
                </div>
                <ChevronDown className="h-4 w-4" />
              </Button>
            </PopoverTrigger>
            <PopoverContent className="w-48 bg-playli-secondary border-gray-700 p-2" align="end">
              <div className="space-y-1">
                <Link href="/settings">
                  <Button
                    variant="ghost"
                    className="w-full justify-start p-2 text-sm text-playli-secondary hover:text-white hover:bg-gray-700"
                  >
                    <SettingsIcon className="h-4 w-4 mr-2" />
                    Settings
                  </Button>
                </Link>
                <Button
                  variant="ghost"
                  className="w-full justify-start p-2 text-sm text-playli-secondary hover:text-white hover:bg-gray-700"
                  onClick={() => {
                    // Logout logic here
                    console.log('Logging out...');
                  }}
                >
                  <LogOut className="h-4 w-4 mr-2" />
                  Logout
                </Button>
              </div>
            </PopoverContent>
          </Popover>
        </div>

        {/* Mobile Menu Button */}
        <Button
          variant="ghost"
          size="sm"
          className="md:hidden p-2"
          onClick={onMobileMenuToggle}
        >
          <Menu className="h-5 w-5 text-white" />
        </Button>
      </div>

      {/* Mobile Bottom Navigation - Fixed at bottom */}
      <div className="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-playli-primary border-t border-gray-700">
        <div className="flex items-center justify-between px-1 py-1">
          {modules.slice(0, 8).map((module) => {
            const Icon = module.icon;
            const isActive = activeModule === module.id;
            
            return (
              <Link key={module.id} href={module.path}>
                <Button
                  variant="ghost"
                  className={`flex flex-col items-center p-1 text-xs min-w-0 flex-1 ${
                    isActive 
                      ? 'text-playli-accent' 
                      : 'text-playli-secondary hover:text-white'
                  }`}
                >
                  <Icon className="h-3 w-3 mb-0.5" />
                  <span className="truncate max-w-full text-[8px] leading-none">
                    {module.label.split(' ')[0]}
                  </span>
                </Button>
              </Link>
            );
          })}
          
          {/* Settings with Logout Popover */}
          <Popover>
            <PopoverTrigger asChild>
              <Button
                variant="ghost"
                className={`flex flex-col items-center p-1 text-xs min-w-0 flex-1 ${
                  activeModule === 'settings' 
                    ? 'text-playli-accent' 
                    : 'text-playli-secondary hover:text-white'
                }`}
              >
                <SettingsIcon className="h-3 w-3 mb-0.5" />
                <span className="truncate max-w-full text-[8px] leading-none">Settings</span>
              </Button>
            </PopoverTrigger>
            <PopoverContent className="w-32 bg-playli-primary border-gray-700 p-2 mb-2" align="center">
              <div className="space-y-1">
                <Link href="/settings">
                  <Button
                    variant="ghost"
                    className={`w-full justify-start p-2 text-sm ${
                      activeModule === 'settings' 
                        ? 'text-playli-accent bg-playli-primary-dark' 
                        : 'text-playli-secondary hover:text-white hover:bg-gray-700'
                    }`}
                  >
                    <SettingsIcon className="h-4 w-4 mr-2" />
                    Settings
                  </Button>
                </Link>
                <div className="border-t border-gray-700 my-1"></div>
                <Button
                  variant="ghost"
                  className="w-full justify-start p-2 text-sm text-red-400 hover:text-red-300 hover:bg-red-900/20"
                  onClick={() => {
                    console.log('Logging out...');
                    // TODO: Implement logout logic
                  }}
                >
                  <LogOut className="h-4 w-4 mr-2" />
                  Logout
                </Button>
              </div>
            </PopoverContent>
          </Popover>
        </div>
      </div>
    </header>
  );
}
