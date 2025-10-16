import { Button } from "@/components/ui/button";
import { Calendar, CalendarCheck, CalendarPlus, Mail } from "lucide-react";
import { EventTab } from "@/lib/types";

interface EventTabsProps {
  activeTab: EventTab;
  onTabChange: (tab: EventTab) => void;
}

export function EventTabs({ activeTab, onTabChange }: EventTabsProps) {
  const tabs = [
    {
      id: 'your-events' as EventTab,
      label: 'Your Events',
      icon: CalendarCheck
    },
    {
      id: 'all-events' as EventTab,
      label: 'All Events',
      icon: Calendar
    },
    {
      id: 'requested-events' as EventTab,
      label: 'Requested Events',
      icon: CalendarPlus
    },
    {
      id: 'received-invitation' as EventTab,
      label: 'Received Invitation',
      icon: Mail
    }
  ];

  return (
    <div className="px-2 sm:px-6 py-4 bg-playli-primary-dark border-b rounded-lg mx-2 border-gray-700">
      <div className="flex flex-wrap gap-1 sm:gap-2 overflow-x-auto">
        {tabs.map((tab) => {
          const Icon = tab.icon;
          const isActive = activeTab === tab.id;
          
          return (
            <button
              key={tab.id}
              onClick={() => onTabChange(tab.id)}
              className={`
                flex items-center space-x-1 sm:space-x-2 px-2 sm:px-4 py-2 rounded-lg transition-all duration-200 text-xs sm:text-sm font-medium font-poppins whitespace-nowrap
                ${isActive 
                  ? 'bg-playli-primary text-playli-accent shadow-md' 
                  : 'text-playli-secondary hover:text-white hover:bg-playli-primary bg-playli-primary hover:border-gray-500'
                }
              `}
            >
              <Icon className={`h-3 w-3 sm:h-4 sm:w-4 ${isActive ? 'text-playli-primary' : ''}`} />
              <span className="hidden xs:inline sm:inline text-xs sm:text-sm">{tab.label}</span>
            </button>
          );
        })}
      </div>
    </div>
  );
}
