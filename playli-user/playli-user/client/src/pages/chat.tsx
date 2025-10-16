import { useState } from "react";
import { Header } from "@/components/header";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import { Badge } from "@/components/ui/badge";
import {
  Send,
  Smile,
  Paperclip,
  MoreVertical,
  Search,
  Check,
  Plus,
} from "lucide-react";


interface ChatProps {
  onNotificationToggle?: () => void;
}

export default function Chat({ onNotificationToggle }: ChatProps) {
  const [isMobileSidebarOpen, setIsMobileSidebarOpen] = useState(false);
  const [selectedChat, setSelectedChat] = useState("carolyn");
  const [message, setMessage] = useState("");

  const [isFriendsSidebarOpen, setIsFriendsSidebarOpen] = useState(false);
  const friends = [
    {
      id: "carolyn",
      name: "Carolyn Collins",
      avatar:
        "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      status: "active",
      lastMessage: "active this ago",
      time: "02:40 PM",
    },
    {
      id: "alex",
      name: "Alex Williams",
      avatar:
        "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      status: "online",
      lastMessage: "How are you ?",
      time: "02:40 PM",
    },
    {
      id: "rachel",
      name: "Rachel Jordan",
      avatar:
        "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      status: "online",
      lastMessage: "I have arranged the meeting at 3:30",
      time: "02:40 PM",
    },
    {
      id: "alex2",
      name: "Alex Williams",
      avatar:
        "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      status: "online",
      lastMessage: "Sure you did !",
      time: "02:40 PM",
    },
    {
      id: "natasha",
      name: "Natasha Sullivan",
      avatar:
        "https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      status: "online",
      lastMessage: "Still waiting for your reply",
      time: "02:40 PM",
    },
  ];

  const messages = [
    {
      id: 1,
      sender: "Alex Williams",
      content:
        "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut.",
      time: "10:00",
      isRead: true,
    },
    {
      id: 2,
      sender: "me",
      content:
        "Lorem ipsum dolor sit amet, consectetur adipiscing elit,labore et.",
      time: "10:00",
      isRead: true,
    },
    {
      id: 3,
      sender: "Ruth Freeman",
      content: "Lorem ipsum dolor sit amet, consectetur adipiscing elit",
      time: "10:00",
      isRead: true,
    },
    {
      id: 4,
      sender: "me",
      content: "Lorem ipsum dolor sit amet, consectetur adipiscing elit",
      time: "10:00",
      isRead: true,
    },

    {
      id: 5,
      sender: "Patrick Wagner",
      content: "Lorem ipsum dolor sit amet, consectetur adipiscing elit",
      time: "10:00",
      isRead: true,
    },
  ];

  const currentFriend = friends.find((f) => f.id === selectedChat);

  const handleSendMessage = () => {
    if (message.trim()) {
      // TODO: Implement message sending
      console.log("Sending message:", message);
      setMessage("");
    }
  };

  return (
    <div className="min-h-screen  bg-playli-secondary  pb-16 md:pb-0">
      <Header
        onMobileMenuToggle={() => setIsMobileSidebarOpen(!isMobileSidebarOpen)}
        onFriendsToggle={() => setIsFriendsSidebarOpen(!isFriendsSidebarOpen)}
        showFriendsToggle={true}
      />

      <div className="flex h-[calc(100vh-80px)]">
        {/* Friends Sidebar */}
        <div
          className={`${
            selectedChat ? "hidden lg:block" : "block"
          } w-full lg:w-80 bg-playli-primary-dark border-r border-gray-700 flex flex-col`}
        >
          <div className="p-4 border-b border-gray-700">
            <h2 className="text-lg font-semibold text-white mb-1 font-poppins">
              Friends
            </h2>
            <p className="text-sm text-playli-secondary font-poppins">
              Start New Conversation
            </p>

            <div className="relative mt-4">
              <Input
                type="text"
                placeholder="Find Friends"
                className="bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-2 pl-10 text-sm focus:border-playli-accent focus:outline-none w-full text-white placeholder:text-playli-secondary"
              />
              <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-playli-secondary h-4 w-4" />
              <Button className="absolute right-2 top-1/2 transform -translate-y-1/2 bg-playli-accent hover:bg-playli-accent/90 text-playli-primary p-1 h-6 w-6 rounded-full">
                <Plus className="h-3 w-3" />
              </Button>
            </div>
          </div>

          <div className="flex-1 overflow-y-auto">
            {friends.map((friend) => (
              <div
                key={friend.id}
                className={`flex items-center space-x-3 p-4 cursor-pointer transition-colors border-b border-gray-700/50 ${
                  selectedChat === friend.id
                    ? "bg-playli-accent/10 border-l-2 border-l-playli-accent"
                    : "hover:bg-gray-700/50"
                }`}
                onClick={() => setSelectedChat(friend.id)}
              >
                <div className="relative flex-shrink-0">
                  <Avatar className="w-12 h-12 rounded-lg">
                    <AvatarImage src={friend.avatar} alt={friend.name} />
                    <AvatarFallback>
                      {friend.name
                        .split(" ")
                        .map((n) => n[0])
                        .join("")}
                    </AvatarFallback>
                  </Avatar>
                  {friend.status === "active" && (
                    <div className="absolute -bottom-1 -right-1 w-3 h-3 bg-playli-accent rounded-full border-2 border-playli-primary"></div>
                  )}
                </div>
                <div className="flex-1 min-w-0">
                  <div className="flex justify-between items-start mb-1">
                    <h3 className="text-sm font-medium text-white truncate font-poppins">
                      {friend.name}
                    </h3>
                    <span className="text-xs text-playli-secondary font-poppins">
                      {friend.time}
                    </span>
                  </div>
                  <p className="text-xs text-playli-secondary truncate font-poppins">
                    {friend.lastMessage}
                  </p>
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* Chat Area */}
        {selectedChat ? (
          <div className="flex-1 flex">
            {/* Main Chat */}
            <div className="flex-1 flex flex-col">
              {/* Chat Header */}
              <div className="bg-playli-primary-dark border-b border-gray-700 p-4">
                <div className="flex items-center justify-between">
                  <div className="flex items-center space-x-3">
                    <Button
                      variant="ghost"
                      size="sm"
                      className="lg:hidden text-white p-1"
                      onClick={() => setSelectedChat("")}
                    >
                      ←
                    </Button>
                    <div className="relative">
                      <Avatar className="w-10 h-10">
                        <AvatarImage
                          src={currentFriend?.avatar}
                          alt={currentFriend?.name}
                        />
                        <AvatarFallback>
                          {currentFriend?.name
                            .split(" ")
                            .map((n) => n[0])
                            .join("")}
                        </AvatarFallback>
                      </Avatar>
                      <div className="absolute -bottom-1 -right-1 w-3 h-3 bg-playli-accent rounded-full border-2 border-playli-primary"></div>
                    </div>
                    <div>
                      <h3 className="text-white font-medium font-poppins">
                        {currentFriend?.name}
                      </h3>
                      <p className="text-xs text-playli-secondary font-poppins">
                        active 1min ago
                      </p>
                    </div>
                  </div>
                  <div className="flex items-center space-x-2"></div>
                </div>
              </div>

              {/* Messages */}

              <div className="flex-1 overflow-y-auto p-4 space-y-2 bg-gradient-to-b from-playli-primary-dark to-playli-primary-dark bg-playli-primary">
                {messages.map((msg) => (
                  <div
                    key={msg.id}
                    className={`flex ${
                      msg.sender === "me" ? "justify-end" : "justify-start"
                    }`}
                  >
                    <div> <p className="text-playli-accent text-xs mb-1" style={{fontSize:'10px'}}>{msg.sender}</p>
                      <div
                        className={`max-w-xs lg:max-w-md px-2 py-2 rounded-2xl ${
                          msg.sender === "me"
                            ? "bg-playli-accent text-playli-primary-dark rounded-lg"
                            : "bg-playli-primary-dark text-white rounded-lg"
                        }`}
                      >
                        <p className="text-xs font-poppins leading-relaxed">
                          {msg.content}
                        </p>
                      </div>
                      <div className="flex items-center justify-end mt-1">
                        <span className="text-xs opacity-70 font-poppins " style={{fontSize:'8px'}}>
                          {msg.time}
                        </span>
                        {msg.sender === "me" && (
                          <div className="flex">
                            <Check
                              className={`h-3 w-3 ${
                                msg.isRead
                                  ? "text-playli-accent text-xs"
                                  : "opacity-50"
                              }`}
                              style={{fontSize:'8px'}}
                            />
                            <Check
                              className={`h-3 w-3 -ml-1 ${
                                msg.isRead
                                  ? "text-playli-accent text-xs"
                                  : "opacity-50"
                              }`}
                              style={{fontSize:'8px'}}
                            />
                          </div>
                        )}
                      </div>
                    </div>
                  </div>
                ))}
              </div>

              {/* Message Input */}
              <div className="bg-playli-primary-dark border-t border-gray-700 p-4">
                <div className="flex items-center space-x-3">
                  <Button
                    variant="ghost"
                    size="sm"
                    className="text-playli-secondary hover:text-white"
                  >
                    {/* <Paperclip className="h-5 w-5" /> */}
                  </Button>
                  <div className="flex-1 relative">
                    <Input
                      type="text"
                      placeholder="Type a message..."
                      value={message}
                      onChange={(e) => setMessage(e.target.value)}
                      onKeyPress={(e) =>
                        e.key === "Enter" && handleSendMessage()
                      }
                      className="bg-playli-primary-dark border border-gray-600 rounded-full px-6 py-3 pr-12 text-sm focus:border-playli-accent focus:outline-none w-full text-white placeholder:text-playli-secondary"
                    />
                    <Button
                      variant="ghost"
                      size="sm"
                      className="absolute right-3 top-1/2 transform -translate-y-1/2 text-playli-secondary hover:text-white"
                    >
                      
                    </Button>
                  </div>
                  <Button
                    onClick={handleSendMessage}
                    className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary p-3 rounded-full"
                  >
                    <Send className="h-4 w-4" />
                  </Button>
                </div>
              </div>
            </div>

            {/* Right Profile Sidebar */}
            <div className="hidden xl:block w-80 bg-playli-primary-dark border-l border-gray-700 p-6">
              <div className="text-center mb-8">
                <Avatar className="w-20 h-20 mx-auto mb-2 rounded-lg">
                  <AvatarImage
                    src={currentFriend?.avatar}
                    alt={currentFriend?.name}
                  />
                  <AvatarFallback className="text-xl">
                    {currentFriend?.name
                      .split(" ")
                      .map((n) => n[0])
                      .join("")}
                  </AvatarFallback>
                </Avatar>
                <h4 className="text-white font-semibold text-lg font-poppins mb-1">
                  {currentFriend?.name}
                </h4>
                <p className="text-playli-secondary text-xs font-poppins mb-2">
                  London, United Kingdom
                </p>
                {/* <p className="text-playli-secondary text-xs font-poppins leading-relaxed" style={{fontSize:'10px'}}>
                  Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed
                  do eiusmod tempor
                </p> */}
              </div>

              {/* <div>
                <h4 className="text-white font-medium mb-4 font-poppins">
                  Media
                </h4>
                <div className="grid grid-cols-4 gap-2">
                  <img
                    src="https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&h=100"
                    alt="Media"
                    className="w-full h-10 object-cover rounded-lg"
                  />
                  <img
                    src="https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&h=100"
                    alt="Media"
                    className="w-full h-10 object-cover rounded-lg"
                  />
                  <img
                    src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&h=100"
                    alt="Media"
                    className="w-full h-10 object-cover rounded-lg"
                  />
                  <img
                    src="https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&h=100"
                    alt="Media"
                    className="w-full h-10 object-cover rounded-lg"
                  />
                </div>
              </div> */}
            </div>
          </div>
        ) : (
          <div className="flex-1 flex items-center justify-center bg-playli-primary-dark">
            <div className="text-center">
              <h3 className="text-xl font-semibold text-white mb-2 font-poppins">
                Select a conversation
              </h3>
              <p className="text-playli-secondary font-poppins">
                Choose a friend from the list to start chatting
              </p>
            </div>
          </div>
        )}
      </div>
    </div>
  );
}
