import { useState } from "react";
import { Input } from "@/components/ui/input";
import { Button } from "@/components/ui/button";
import { Search, X, Plus } from "lucide-react";
import { friends } from "@/lib/data";
import { Friend } from "@/lib/types";

interface FriendsSidebarProps {
  isOpen?: boolean;
  onClose?: () => void;
  isMobile?: boolean;
}

export function FriendsSidebar({ isOpen = true, onClose, isMobile = false }: FriendsSidebarProps) {
  const [searchQuery, setSearchQuery] = useState("");
  
  const filteredFriends = friends.filter(friend =>
    friend.name.toLowerCase().includes(searchQuery.toLowerCase())
  );

  // If mobile and not open, don't render
  if (isMobile && !isOpen) {
    return null;
  }

  return (
    <>
      {/* Mobile Overlay */}
      {isMobile && isOpen && (
        <div 
          className="fixed inset-0 bg-black/50 z-40 lg:hidden"
          onClick={onClose}
        />
      )}
      
      {/* Sidebar */}
      <aside className={`
        ${isMobile 
          ? `fixed left-0 top-0 h-full w-80 z-50 transform transition-transform duration-300 ${isOpen ? 'translate-x-0' : '-translate-x-full'}`
          : 'w-80 hidden lg:flex'
        } 
        bg-playli-primary-dark border-r border-gray-700 flex flex-col
      `}>
        <div className="p-4 border-b border-gray-700">
          <div className="flex items-center justify-between mb-2">
            <div>
              <h4 className="text-lg font-semibold text-white font-poppins">Friends</h4>
              <p className="text-xs text-playli-secondary font-poppins">Start New Conversation</p>
            </div>
            {isMobile && onClose && (
              <Button
                variant="ghost"
                size="sm"
                onClick={onClose}
                className="text-white hover:bg-gray-700"
              >
                <X className="h-4 w-4" />
              </Button>
            )}
          </div>
        
        <div className="relative">
          <Input
            type="text"
            placeholder="Search here..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-2 pl-10 text-sm focus:border-playli-accent focus:outline-none text-white placeholder:text-playli-secondary"
          />
          <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-playli-secondary h-4 w-4" />
          <Button className="absolute right-2 top-1/2 transform -translate-y-1/2 bg-playli-accent hover:bg-playli-accent/90 text-playli-primary p-1 h-6 w-6 rounded-full">
            <Plus className="h-3 w-3" />
          </Button>
        </div>
      </div>

      <div className="flex-1 overflow-y-auto p-4">
        <div className="space-y-1">
          {filteredFriends.map((friend) => (
            <div 
              key={friend.id}
              className="flex items-center space-x-3 p-2 rounded-lg hover:bg-playli-primary-dark transition-colors cursor-pointer border-b border-gray-700/30 last:border-b-0"
            >
              <div className="relative">
                <img 
                  src={friend.avatar} 
                  alt={friend.name}
                  className="w-12 h-12 rounded-lg"
                />
                {friend.status === 'Active Now' && (
                  <div className="absolute -bottom-1 -right-1 w-3 h-3 bg-playli-accent rounded-full border-2 border-playli-primary"></div>
                )}
              </div>
              <div className="flex-1 min-w-0">
                <h4 className="text-sm font-medium text-white font-poppins truncate">{friend.name}</h4>
                <p className={`text-xs font-poppins ${
                  friend.status === 'Active Now' 
                    ? 'text-playli-accent' 
                    : 'text-playli-secondary'
                }`}>
                  {friend.status}
                </p>
              </div>
            </div>
          ))}
          
          {filteredFriends.length === 0 && (
            <div className="text-center py-8">
              <p className="text-playli-secondary text-sm">No friends found</p>
            </div>
          )}
        </div>
      </div>
    </aside>
    </>
  );
}
