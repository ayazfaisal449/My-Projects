import { MessageCircle } from "lucide-react";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import { Label } from "@/components/ui/label";
interface EventDetailsModalProps {
  event: any | null;
  isOpen: boolean;
  onClose: () => void;
  onOpenChat?: (eventId: number) => void;
}

export default function EventDetailsModal({
  event,
  isOpen,
  onClose,
  onOpenChat,
}: EventDetailsModalProps) {
  if (!event) return null;

  // Format date for display
  const formatDate = (date: Date) => {
    return date.toLocaleDateString("en-US", {
      year: "numeric",
      month: "long",
      day: "numeric",
    });
  };

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-2xl h-[450px] bg-[#112032] border-gray-700 flex flex-col p-0 rounded-lg shadow-lg overflow-hidden">
        <DialogHeader className="p-4 border-b border-gray-700">
          <DialogTitle className="text-xl font-semibold text-white">
            Event Details : E - {event.id}
          </DialogTitle>
        </DialogHeader>

        <div className="flex-1 p-4 overflow-y-auto ">
         

          <div className="space-y-8">
            <div className="flex items-center justify-between space-x-6">
              <div className="flex space-x-4 space-y-1  ">
                <Avatar className="w-20 h-20">
                  <AvatarImage
                    className="rounded-full"
                    src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&h=100&fit=crop&crop=face"
                  />
                  <AvatarFallback className="bg-gray-600 text-lg">
                    {/* {event.fullName.split(' ').map(n => n[0]).join('')} */}
                  </AvatarFallback>
                </Avatar>
                <div>
                  <h3 className="text-xl font-semibold text-white">
                    Francine Jackson
                  </h3>
                    <h5 className="text-lg font-semibold " style={{color:'#EFAD60'}}>
                 Standard Boosted
                  </h5>
                  <p className="text-gray-400 text-sm">User</p>
                </div>
              </div>

              {onOpenChat && (
                <MessageCircle
                  className="w-6 h-6 text-[#27ae60] cursor-pointer hover:text-[#2ecc71] transition-colors duration-200"
                  onClick={() => onOpenChat(event.id)}
                />
              )}
            </div>

            <div className="grid grid-cols-3 md:grid-cols-3 gap-6">
              <div>
                <Label className="text-white font-medium">Sports Type :</Label>
                <p className=" text-gray-400 text-sm">Football</p>
              </div>
              <div>
                <Label className="text-white font-medium">Event Name :</Label>
                <p className=" text-gray-400 text-sm">Event 01</p>
              </div>
              <div>
                <Label className="text-white font-medium">Skill Level :</Label>
                <p className=" text-gray-400 text-sm">Beginner</p>
              </div>
              <div>
                <Label className="text-white font-medium">
                  Event Start Date :
                </Label>
                <p className=" text-gray-400 text-sm">03/06/2025</p>
              </div>
              <div>
                <Label className="text-white font-medium">
                  Event End Date :
                </Label>
                <p className=" text-gray-400 text-sm">03/06/2025</p>
              </div>
              <div>
                <Label className="text-white font-medium">
                  Total Members :
                </Label>
                <p className=" text-gray-400 text-sm">10</p>
              </div>
              <div className="md:col-span-2">
                <Label className="text-white font-medium">
                  Event Location :
                </Label>
                <p className=" text-gray-400 text-sm">
                  5219 Yoshiko Shoal, Leschfurt, Hawaii, 08309, USA
                </p>
              </div>
            </div>
          </div>
          {/* Event Participants Grid */}
        </div>

        {/* Chat Button */}
      </DialogContent>
    </Dialog>
  );
}
