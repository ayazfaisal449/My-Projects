// import {
//   Dialog,
//   DialogContent,
//   DialogHeader,
//   DialogTitle,
// } from "@/components/ui/dialog";
// import { Badge } from "@/components/ui/badge";
// import { X } from "lucide-react";

// interface EventDetailModalProps {
//   isOpen: boolean;
//   onClose: () => void;
//   event: any;
// }

// export function EventDetailModal({
//   isOpen,
//   onClose,
//   event,
// }: EventDetailModalProps) {
//   if (!event) return null;

//   return (
//     <Dialog open={isOpen} onOpenChange={onClose}>
//       <DialogContent className="bg-playli-primary-dark border-0 max-w-xl">
//         <DialogHeader className="flex flex-row items-center justify-between">
//           <DialogTitle className="text-white font-poppins text-lg">
//             E - {event.id}
//           </DialogTitle>
//           <button
//             onClick={onClose}
//             className="absolute right-4 top-4 text-gray-400 hover:text-white"
//           ></button>
//         </DialogHeader>

//         <div className="space-y-4">
//           {/* Organizer */}
//           <div className="flex items-center space-x-3">
//             <img
//               src={
//                 event.organizer?.avatar ||
//                 "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
//               }
//               alt={event.organizer?.name || "Organizer"}
//               className="w-10 h-10 rounded-full"
//             />
//             <div>
//               <h3 className="text-white font-poppins font-medium">
//                 {event.organizer?.name || "Unknown Organizer"}
//               </h3>
//               <p className="text-sm text-playli-secondary font-poppins">
//                 Organizer
//               </p>
//             </div>
//             <Badge className="bg-yellow-500/20 text-yellow-400 border-none ml-auto">
//               {event.status}
//             </Badge>
//           </div>

//           {/* Event Details */}
//           <div className="grid grid-cols-2 gap-4 text-sm">
//             <div>
//               <p className="text-playli-secondary font-poppins">
//                 Sports Type :
//               </p>
//               <p className="text-white font-poppins">{event.sportsType}</p>
//             </div>
//             <div>
//               <p className="text-playli-secondary font-poppins">Event Name :</p>
//               <p className="text-white font-poppins">{event.name}</p>
//             </div>
//             <div>
//               <p className="text-playli-secondary font-poppins">
//                 Skill Level :
//               </p>
//               <p className="text-white font-poppins">Beginner</p>
//             </div>
//             <div>
//               <p className="text-playli-secondary font-poppins">
//                 Event Start Date :
//               </p>
//               <p className="text-white font-poppins">{event.eventDate}</p>
//             </div>
//             <div>
//               <p className="text-playli-secondary font-poppins">
//                 Event End Date :
//               </p>
//               <p className="text-white font-poppins">
//                 {event.endDate || event.eventDate}
//               </p>
//             </div>
//             <div>
//               <p className="text-playli-secondary font-poppins">Event Type :</p>
//               <p className="text-white font-poppins">Lorem</p>
//             </div>
//             <div>
//               <p className="text-playli-secondary font-poppins">
//                 Required Members :
//               </p>
//               <p className="text-white font-poppins">
//                 {event.requiredUsers || 12}
//               </p>
//             </div>
//             <div>
//               <p className="text-playli-secondary font-poppins">
//                 Event Location :
//               </p>
//               <p className="text-white font-poppins">
//                 {event.location || "123 Main Street"}
//               </p>
//             </div>
//           </div>
//         </div>
//       </DialogContent>
//     </Dialog>
//   );
// }
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import { Badge } from "@/components/ui/badge";
import { X } from "lucide-react";
import { useState } from "react";
interface EventDetailModalProps {
  isOpen: boolean;
  onClose: () => void;
  event: any;
  onEventCompleted?: (user: any) => void; // ✅ NEW PROP
}

export function EventDetailModal({
  isOpen,
  onClose,
  event,
  onEventCompleted,
}: EventDetailModalProps) {
  if (!event) return null;

  const handleDialogChange = (open: boolean) => {
    if (!open) {
      // ✅ Only fire if status is completed
      if (event?.status === "Completed" && onEventCompleted) {
        onEventCompleted(event.organizer); // You can change this to event.user if needed
      } else {
        onClose();
      }
    }
  };
const [isRatingOpen, setIsRatingOpen] = useState(false);
const [ratingEvent, setRatingEvent] = useState<typeof event[0] | null>(null); // Assuming events is typed
// cons [setExpandedCardIndex(null); 
const [expandedCardIndex, setExpandedCardIndex] =useState(null);

  return (
    <Dialog open={isOpen} onOpenChange={handleDialogChange}>
      <DialogContent className="bg-playli-primary-dark border-0 max-w-xl">
        <DialogHeader className="flex flex-row items-center justify-between">
          <DialogTitle className="text-white font-poppins text-lg">
            {event.id}
          </DialogTitle>
          <button
            onClick={onClose}
            className="absolute right-4 top-4 text-gray-400 hover:text-white"
          ></button>
        </DialogHeader>

        <div className="space-y-4">
          {/* Organizer */}
          <div className="flex items-center space-x-3">
            <img
              src={
                event.organizer?.avatar ||
                "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=40&h=40"
              }
              alt={event.organizer?.name || "Organizer"}
              className="w-10 h-10 rounded-full"
            />
            <div>
              <h3 className="text-white font-poppins font-medium">
                {event.organizer?.name || "Unknown Organizer"}
              </h3>
              <p className="text-sm text-playli-secondary font-poppins">
                Organizer
              </p>
            </div>
        <Badge
  className="bg-yellow-500/20 text-yellow-400 border-none ml-auto cursor-pointer"
  onClick={(e) => {
    e.stopPropagation(); // prevent click bubbling
    setExpandedCardIndex(null); // 👈 close the card
    setRatingEvent(event);      // 👈 set selected event for rating
    setIsRatingOpen(true);      // 👈 open the modal
  }}
>
  {event.status}
</Badge>


          </div>

          {/* Event Details */}
          <div className="grid grid-cols-2 gap-4 text-sm">
            <div>
              <p className="text-playli-secondary font-poppins">
                Sports Type :
              </p>
              <p className="text-white font-poppins">{event.sportsType}</p>
            </div>
            <div>
              <p className="text-playli-secondary font-poppins">Event Name :</p>
              <p className="text-white font-poppins">{event.name}</p>
            </div>
            <div>
              <p className="text-playli-secondary font-poppins">
                Skill Level :
              </p>
              <p className="text-white font-poppins">Beginner</p>
            </div>
            <div>
              <p className="text-playli-secondary font-poppins">
                Event Start Date :
              </p>
              <p className="text-white font-poppins">{event.eventDate}</p>
            </div>
            <div>
              <p className="text-playli-secondary font-poppins">
                Event End Date :
              </p>
              <p className="text-white font-poppins">
                {event.endDate || event.eventDate}
              </p>
            </div>
            <div>
              <p className="text-playli-secondary font-poppins">Event Type :</p>
              <p className="text-white font-poppins">Lorem</p>
            </div>
            <div>
              <p className="text-playli-secondary font-poppins">
                Required Members :
              </p>
              <p className="text-white font-poppins">
                {event.requiredUsers || 12}
              </p>
            </div>
            <div>
              <p className="text-playli-secondary font-poppins">
                Event Location :
              </p>
              <p className="text-white font-poppins">
                {event.location || "123 Main Street"}
              </p>
            </div>
          </div>
        </div>
      </DialogContent>
    </Dialog>
  );
}
