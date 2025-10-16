import { Link, useLocation } from "wouter";
import { Button } from "@/components/ui/button";
import { 
  LayoutDashboard, 
  Calendar, 
  UserCheck, 
  Zap, 
  User, 
  BarChart3, 
  MessageCircle 
} from "lucide-react";
import { Module } from "@/lib/types";

interface MobileBottomNavProps {
  className?: string;
}

export function MobileBottomNav({ className = "" }: MobileBottomNavProps) {
  const [location] = useLocation();
  
  const getModuleFromPath = (path: string): Module => {
    if (path.includes('/chat')) return 'chat';
    if (path.includes('/reports')) return 'reports';
    if (path.includes('/event-management')) return 'event-management';
    if (path.includes('/team-management')) return 'team-management';
    if (path.includes('/boosted-events')) return 'boosted-events';
    if (path.includes('/user-management')) return 'user-management';
    return 'dashboard';
  };

  const activeModule = getModuleFromPath(location);

  const bottomNavModules = [
    { 
      id: 'dashboard' as Module, 
      icon: LayoutDashboard, 
      label: 'Dashboard', 
      path: '/dashboard' 
    },
    { 
      id: 'event-management' as Module, 
      icon: Calendar, 
      label: 'Events', 
      path: '/event-management' 
    },
    { 
      id: 'team-management' as Module, 
      icon: UserCheck, 
      label: 'Teams', 
      path: '/team-management' 
    },
    { 
      id: 'boosted-events' as Module, 
      icon: Zap, 
      label: 'Boosted', 
      path: '/boosted-events' 
    },
    { 
      id: 'user-management' as Module, 
      icon: User, 
      label: 'Users', 
      path: '/user-management' 
    },
    { 
      id: 'reports' as Module, 
      icon: BarChart3, 
      label: 'Reports', 
      path: '/reports' 
    },
    { 
      id: 'chat' as Module, 
      icon: MessageCircle, 
      label: 'Chat', 
      path: '/chat' 
    }
  ];

  return (
    <div className={`lg:hidden fixed bottom-0 left-0 right-0 bg-playli-primary border-t border-gray-700 z-40 ${className}`}>
      <div className="flex items-center justify-between px-1 py-2">
        {bottomNavModules.map((module) => {
          const Icon = module.icon;
          const isActive = activeModule === module.id;
          
          return (
            <Link key={module.id} href={module.path}>
              <Button
                variant="ghost"
                size="sm"
                className={`
                  flex items-center justify-center px-3 py-3 rounded-lg transition-all duration-200 h-auto min-w-0
                  ${isActive 
                    ? 'text-playli-accent' 
                    : 'text-playli-secondary hover:text-white hover:bg-playli-primary-dark'
                  }
                `}
              >
                <Icon className={`h-5 w-5 ${isActive ? 'text-playli-accent' : ''}`} />
              </Button>
            </Link>
          );
        })}
      </div>
    </div>
  );
}