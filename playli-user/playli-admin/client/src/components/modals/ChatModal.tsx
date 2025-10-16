import { useState, useEffect, useRef } from "react";
import { Send } from "lucide-react";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import { ScrollArea } from "@/components/ui/scroll-area";
import { useToast } from "@/hooks/use-toast";

interface ChatModalProps {
  eventId: number | null;
  isOpen: boolean;
  onClose: () => void;
}

interface Message {
  id: number;
  user: {
    fullName: string;
    avatar?: string;
  };
  message: string;
  createdAt: Date;
}

export default function ChatModal({
  eventId,
  isOpen,
  onClose,
}: ChatModalProps) {
  const [message, setMessage] = useState("");
  const [messages, setMessages] = useState<Message[]>([
    {
      id: 1,
      user: {
        fullName: "Alex Henderson",
        avatar:
          "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&crop=face",
      },
      message:
        "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.",
      createdAt: new Date("2025-06-28T14:30:00"),
    },
    {
      id: 2,
      user: {
        fullName: "Josephin Water",
        avatar: "https://randomuser.me/api/portraits/women/1.jpg",
      },
      message: "Lorem ipsum dolor sit amet, consectetur adipiscing elit.",
      createdAt: new Date("2025-06-28T14:32:00"),
    },
    {
      id: 3,
      user: {
        fullName: "Sandra Cooper",
        avatar:
          "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face",
      },
      message:
        "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.",
      createdAt: new Date("2025-06-28T14:35:00"),
    },
  ]);
  const messagesEndRef = useRef<HTMLDivElement>(null);
  const { toast } = useToast();
  const currentUser = "Josephin Water"; // Hardcoded current user

  const handleSendMessage = (e: React.FormEvent) => {
    e.preventDefault();
    if (!message.trim()) return;
    const newMessage: Message = {
      id: messages.length + 1,
      user: {
        fullName: currentUser,
        avatar: "https://randomuser.me/api/portraits/women/1.jpg",
      },
      message: message,
      createdAt: new Date(),
    };
    setMessages((prev) => [...prev, newMessage]);
    setMessage("");
    toast({
      title: "Message Sent",
      description: "Your message has been added to the chat.",
      variant: "default",
    });
  };

  const scrollToBottom = () => {
    messagesEndRef.current?.scrollIntoView({ behavior: "smooth" });
  };

  useEffect(() => {
    scrollToBottom();
  }, [messages]);

  // Format time for display
  const formatTime = (date: Date) => {
    return date.toLocaleTimeString([], {
      hour: "2-digit",
      minute: "2-digit",
      hour12: true,
    });
  };

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-2xl h-[500px] bg-[#112032] border-gray-700 flex flex-col p-0 rounded-lg shadow-lg">
        <DialogHeader className="p-4 border-b border-gray-700">
          <DialogTitle className="text-lg font-semibold text-white">
            Event Chat
          </DialogTitle>
        </DialogHeader>

        <ScrollArea className="flex-1 p-4 overflow-y-auto hide-scrollbar">
          <div className="space-y-4">
            {messages.length === 0 ? (
              <div className="flex items-center justify-center py-8">
                <div className="text-gray-400">
                  No messages yet. Start the conversation!
                </div>
              </div>
            ) : (
              messages.map((msg) => {
                const isCurrentUser = msg.user.fullName === currentUser;
                return (
                  <div
                    key={msg.id}
                    className={`flex items-start space-x-3 ${
                      isCurrentUser ? "justify-end" : "justify-start"
                    }`}
                  >
                    {!isCurrentUser && (
                      <Avatar className="w-8 h-8 flex-shrink-0">
                        <AvatarImage
                          src={msg.user.avatar}
                          className="rounded-full"
                        />
                        <AvatarFallback className="bg-gray-600 text-xs text-white rounded-full">
                          {msg.user.fullName
                            .split(" ")
                            .map((n) => n[0])
                            .join("")}
                        </AvatarFallback>
                      </Avatar>
                    )}
                    <div className="flex flex-col min-w-0">
                      <div
                        className={`rounded-lg p-3 shadow-sm ${
                          isCurrentUser
                            ? "bg-[#27ae60] text-white"
                            : "bg-[#112032] text-white"
                        }`}
                      >
                        <p className="text-sm break-words">{msg.message}</p>
                      </div>
                      <p className="text-xs text-[#bdc3c7] mt-1 justify-end">
                        {formatTime(msg.createdAt)}
                      </p>
                    </div>
                    {isCurrentUser && (
                      <Avatar className="w-8 h-8 flex-shrink-0">
                        <AvatarImage
                          src={msg.user.avatar}
                          className="rounded-full"
                        />
                        <AvatarFallback className="bg-gray-600 text-xs text-white rounded-full">
                          {msg.user.fullName
                            .split(" ")
                            .map((n) => n[0])
                            .join("")}
                        </AvatarFallback>
                      </Avatar>
                    )}
                  </div>
                );
              })
            )}
            <div ref={messagesEndRef} />
          </div>
        </ScrollArea>

        <div className="p-4 border-t border-gray-700">
          <form
            onSubmit={handleSendMessage}
            className="flex items-center space-x-2"
          >
            <Input
              value={message}
              onChange={(e) => setMessage(e.target.value)}
              placeholder="Type a message..."
              className="flex-1 bg-[#1a2a44] text-white border-gray-600 focus:border-[#27ae60] rounded-lg placeholder-gray-400"
              disabled={true}
            />
            <Button
              type="submit"
              size="sm"
              className="bg-[#27ae60] hover:bg-[#2ecc71] text-white px-4 rounded-lg transition-colors duration-200"
              disabled={!message.trim()}
            >
              <Send className="w-4 h-4" />
            </Button>
          </form>
        </div>
      </DialogContent>
    </Dialog>
  );
}
