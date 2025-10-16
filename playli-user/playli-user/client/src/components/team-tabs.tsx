import { Users, UserCheck, Calendar, Mail } from "lucide-react";

export type TeamTab = 'my-teams' | 'invited-players' | 'match-results' | 'received-invitations';

interface TeamTabsProps {
  activeTab: TeamTab;
  onTabChange: (tab: TeamTab) => void;
}

export function TeamTabs({ activeTab, onTabChange }: TeamTabsProps) {
  const tabs = [
    { id: 'my-teams' as TeamTab, label: 'My Teams', icon: Users },
    { id: 'invited-players' as TeamTab, label: 'Invited Players', icon: UserCheck },
    { id: 'match-results' as TeamTab, label: 'Match Results', icon: Calendar },
    { id: 'received-invitations' as TeamTab, label: 'Received Invitations', icon: Mail }
  ];

  return (
    <div className="px-4 sm:px-6 py-4 bg-playli-primary-dark border-b border-gray-700">
      <div className="flex flex-wrap gap-2">
        {tabs.map((tab) => {
          const Icon = tab.icon;
          const isActive = activeTab === tab.id;
          
          return (
            <button
              key={tab.id}
              onClick={() => onTabChange(tab.id)}
              className={`
                flex items-center space-x-2 px-3 sm:px-4 py-2 rounded-lg transition-all duration-200 text-sm font-medium font-poppins
                ${isActive 
                  ? 'bg-playli-primary text-playli-accent shadow-md' 
                  : 'text-playli-secondary hover:text-white hover:bg-playli-primary bg-playli-primary hover:border-gray-500'
                }
              `}
            >
              <Icon className={`h-4 w-4 ${isActive ? 'text-playli-primary' : ''}`} />
              <span className="hidden sm:inline">{tab.label}</span>
            </button>
          );
        })}
      </div>
    </div>
  );
}