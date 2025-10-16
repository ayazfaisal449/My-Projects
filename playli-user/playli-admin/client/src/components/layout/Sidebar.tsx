import { Button } from '@/components/ui/button';
import { useNavigation } from '@/hooks/useNavigation';
import { cn } from '@/lib/utils';
import {
  Calendar,
  FileText,
  LayoutGrid,
  ReceiptText,
  Settings,
  Users
} from 'lucide-react';
import { Link } from 'wouter';
import logo from '../../assets/Logo.png';

interface SidebarProps {
  isOpen: boolean;
  onClose: () => void;
}

export function Sidebar({ isOpen, onClose }: SidebarProps) {
  const { activeItem, navigationItems } = useNavigation();

  const getIcon = (iconName: string) => {
    const iconMap: Record<string, React.ReactNode> = {
      'grid-3x3': <LayoutGrid className="w-7 h-7" />,
      'users': <Users className="w-7 h-7" />,
      'calendar': <Calendar className="w-7 h-7" />,
      'receipt-text': <ReceiptText className="w-7 h-7" />,
      'file-text': <FileText className="w-7 h-7" />,
      'settings': <Settings className="w-7 h-7" />,
    };
    return iconMap[iconName] || <LayoutGrid className="w-7 h-7" />;
  };

  return (
    <>
      {/* Mobile Overlay */}
      {isOpen && (
        <div 
          className="fixed inset-0 bg-black bg-opacity-50 mobile-menu-overlay z-40 lg:hidden"
          onClick={onClose}
        />
      )}

      {/* Sidebar */}
      <aside 
        className={cn(
          "fixed lg:static inset-y-0 left-0 z-50 w-72 transition-transform duration-300 ease-in-out",
          "transform lg:translate-x-0",
          isOpen ? "translate-x-0" : "-translate-x-full"
        )}
        style={{ backgroundColor: '#112032' }}
      >
        <div className="flex flex-col h-full">
          {/* Logo Section */}
          <div className="flex items-center px-6 py-3 border-gray-700">
            <div className="flex items-center space-x-2">
              <div 
                className="  flex items-center justify-center"
              
              >
                <img 
      src={logo}
      alt="Playli for Logo"
      className="w-130 h-130 object-contain"
    />
              </div>
              {/* <span 
                className="text-xl font-semibold text-white"
              >
                Playli
              </span>
              <span 
                className="text-xs px-2 py-1 rounded bg-gray-700 text-gray-400"
              >
                Beta
              </span> */}
            </div>
            {/* <div className="flex lg:hidden items-center space-x-2">
  <div 
    className="w-8 h-8 rounded-lg flex items-center justify-center"
    style={{ backgroundColor: '#16DB65' }}
  >
     <img src={LogoSvg} alt="Logo" />
  </div>
  
</div> */}
          </div>
          
          {/* Navigation Menu */}
          <nav className="flex-1 px-4 py-6 space-y-2">
            {navigationItems.map((item:any) => (
              <Link key={item.id} href={item.path}>
                <Button
                  variant="ghost"
                 className={cn(
                    "w-full justify-start px-4 py-3 h-auto font-medium transition-colors duration-200",
                    "hover:bg-gray-700/200",
                    activeItem === item.id
                      ? "sidebar-item-active font-semibold"
                      : "text-gray-400 hover:text-white"
                  )}
                  onClick={() => {
                    if (window.innerWidth < 1024) {
                      onClose();
                    }
                  }}
                >
                  <span className="mr-3">{getIcon(item.icon)}</span>
                  <span>{item.label}</span>
                </Button>
              </Link>
            ))}
          </nav>
        </div>
      </aside>
    </>
  );
}
