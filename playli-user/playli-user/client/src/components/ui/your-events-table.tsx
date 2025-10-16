import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import { Button } from "@/components/ui/button";
import { useState } from "react";
import { Eye, Trash2, X, Rocket, MessageSquareText } from "lucide-react";
import { Event } from "@/lib/types";
import {
  Tooltip,
  TooltipTrigger,
  TooltipContent,
} from "@/components/ui/tooltip";
import {
  Dialog,
  DialogContent,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
type Props = {
  events: Event[];
  onViewEvent: (id: string) => void;
  onDeleteEvent: (id: string) => void;
  onCancelEvent: (id: string) => void;
  onBoostEvent: (id: string) => void;
};

export function YourEventsTable({
  events,
  onViewEvent,
  onDeleteEvent,
  onCancelEvent,
  onBoostEvent,
}: Props) {
  const getStatusColor = (status: string) => {
    switch (status.toLowerCase()) {
      case "active":
        return "bg-[#10536b] text-white";
      case "completed":
        return "bg-[#125841] text-white";
      case "cancelled":
        return "bg-[#55222e] text-white";
      default:
        return "bg-[#0f172a] text-white";
    }
  };
  const [isDeleteModalOpen, setDeleteModalOpen] = useState(false);
  const [selectedEventId, setSelectedEventId] = useState<string | null>(null);
  const [expandedCard, setExpandedCard] = useState<string | null>(null);
 const [isExpanded, setIsExpanded] = useState(false);

  const toggleCard = (e:any) => {
    e.stopPropagation();
    setIsExpanded((prev) => !prev);
  };
 
  const getPlanColor = (plan: string) => {
    switch (plan.toLowerCase()) {
      case "pro boosted":
        return "text-green-400";
      case "standard boosted":
        return "text-green-300";
      case "light boosted":
        return "text-white";
      case "no boosted":
      case "no boost":
        return "text-red-500";
      default:
        return "text-gray-300";
    }
  };

  function onChatEvent(id: string): void {
    throw new Error("Function not implemented.");
  }

  return (
    <>
      <div className="hidden md:block">
        <Table>
          <TableHeader className="bg-green-500/20">
            <TableRow>
              <TableHead className="text-white">Event ID</TableHead>
              <TableHead className="text-white">Event Name</TableHead>
              <TableHead className="text-white">Sports Type</TableHead>
              <TableHead className="text-white">Event Date</TableHead>
              <TableHead className="text-white">Event Plan Type</TableHead>
              <TableHead className="text-white">Remaining Time</TableHead>
              <TableHead className="text-white">Event Status</TableHead>
              <TableHead className="text-white">Action</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {events.map((event) => (
              <TableRow key={event.id}>
                <TableCell className="text-white">{event.id}</TableCell>
                <TableCell className="text-white">{event.name}</TableCell>
                <TableCell className="text-white">{event.sport}</TableCell>
                <TableCell className="text-white">{event.date}</TableCell>
                <TableCell
                  className={`${getPlanColor(
                    event.plan
                  )} font-medium  cursor-pointer`}
                >
                  <Tooltip>
                    <TooltipTrigger asChild>
                      <span>{event.plan}</span>
                    </TooltipTrigger>
                    <TooltipContent>
                      <p>Benefits Of Boosting</p>
                    </TooltipContent>
                  </Tooltip>
                </TableCell>
                <TableCell className="text-white">
                  <span
                    className={
                      event.remainingTime === "0 Days"
                        ? "text-green-500 font-semibold "
                        : ""
                    }
                  >
                    {event.remainingTime}
                  </span>
                </TableCell>
                <TableCell>
                  <span
                    className={`px-2 py-1 rounded-lg w-100 text-sm ${getStatusColor(
                      event.status
                    )}`}
                  >
                    {event.status}
                  </span>
                </TableCell>
                {/* <TableCell className="space-x-2 flex items-center">
              <Tooltip>
                <TooltipTrigger asChild>
                  <button onClick={() => onViewEvent(event.id)}>
                    <Eye size={18} />
                  </button>
                </TooltipTrigger>
                <TooltipContent><p>View</p></TooltipContent>
              </Tooltip>

              <Tooltip>
                <TooltipTrigger asChild>
                  <button onClick={() => onDeleteEvent(event.id)}>
                    <Trash2 size={18} className="text-red-500" />
                  </button>
                </TooltipTrigger>
                <TooltipContent><p>Delete</p></TooltipContent>
              </Tooltip>

              <Tooltip>
                <TooltipTrigger asChild>
                  <button onClick={() => onCancelEvent(event.id)}>
                  
                     <X size={18} className="text-yellow-500" />
                  </button>
                </TooltipTrigger>
                <TooltipContent><p>Cancel</p></TooltipContent>
              </Tooltip>

            </TableCell> */}
                <TableCell className="flex gap-2 items-center">
                  {event.status.toLowerCase() === "joined" && (
                    <Tooltip>
                      <TooltipTrigger asChild>
                        <button onClick={() => onChatEvent(event.id)}>
                          <MessageSquareText
                            size={18}
                            className="text-green-500"
                          />
                        </button>
                      </TooltipTrigger>
                      <TooltipContent>
                        <p>Chat</p>
                      </TooltipContent>
                    </Tooltip>
                  )}
                  <Tooltip>
                    <TooltipTrigger asChild>
                      <button onClick={() => onViewEvent(event.id)}>
                        <Eye size={18} className="text-blue-500" />
                      </button>
                    </TooltipTrigger>
                    <TooltipContent>
                      <p>View</p>
                    </TooltipContent>
                  </Tooltip>

                  <Tooltip>
                    <TooltipTrigger asChild>
                      <button
                        onClick={() => {
                          setSelectedEventId(event.id);
                          setDeleteModalOpen(true);
                        }}
                      >
                        <Trash2 size={18} className="text-red-500" />
                      </button>
                    </TooltipTrigger>
                    <TooltipContent>
                      <p>Delete</p>
                    </TooltipContent>
                  </Tooltip>

                  {event.remainingTime === "0 Days" ? (
                    <Tooltip>
                      <TooltipTrigger asChild>
                        <button onClick={() => onBoostEvent(event.id)}>
                          <Rocket size={18} className="text-green-500" />
                        </button>
                      </TooltipTrigger>
                      <TooltipContent>
                        <p>Boost</p>
                      </TooltipContent>
                    </Tooltip>
                  ) : (
                    <Tooltip>
                      <TooltipTrigger asChild>
                        <button onClick={() => onCancelEvent(event.id)}>
                          <X size={18} className="text-yellow-500" />
                        </button>
                      </TooltipTrigger>
                      <TooltipContent>
                        <p>Cancel</p>
                      </TooltipContent>
                    </Tooltip>
                  )}
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
      </div>
      {/* Mobile Card View */}
      <div className="md:hidden space-y-4">
        {events.map((event) => {
          return (
           <div
      className="bg-[#0C1C2E] rounded-2xl p-4 border border-gray-700 shadow-md flex flex-col gap-3 max-w-md mx-auto text-white transition-all duration-300"
    >
      {/* Header Info */}
      <div className="flex justify-between items-start">
        <div>
          <p className="text-lg font-bold">{event.name}</p>
          <p className="text-sm text-white mt-1">{event.date}</p>
        </div>
        <span
          className={`px-3 py-1 rounded-lg text-sm font-medium ${getStatusColor(
            event.status
          )}`}
        >
          {event.status}
        </span>
      </div>

      {/* View Details trigger */}
      <button
        onClick={toggleCard}
        className="text-[#39A7FF] text-sm flex items-center gap-1 w-fit hover:underline"
      >
        {isExpanded ? "Hide Details" : "View Details"} <span>›</span>
      </button>

      {/* Expanded Details */}
      {isExpanded && (
        <div className="space-y-3 border-t border-gray-700 pt-3">
          {/* Event ID */}
          <p className="text-sm text-gray-400">
            <span className="text-white font-medium">Event ID:</span> {event.id}
          </p>

          {/* Plan Type */}
          <p className="text-sm text-gray-400">
            <span className="text-white font-medium">Plan Type:</span>{" "}
            <span className="text-green-400 font-semibold">{event.plan}</span>
          </p>

          {/* Remaining Time */}
          <p className="text-sm text-gray-400">
            <span className="text-white font-medium">Remaining Time:</span>{" "}
            <span
              className={
                event.remainingTime === "0 Days"
                  ? "text-green-500 font-semibold"
                  : "text-white"
              }
            >
              {event.remainingTime}
            </span>
          </p>

          {/* Action Icons */}
            <div className="flex items-center gap-4 pt-2">
                  {event.status.toLowerCase() === 'joined' && (
                    <button onClick={() => onChatEvent(event.id)}>
                      <MessageSquareText size={18} className="text-green-500" />
                    </button>
                  )}
                  <button onClick={() => onViewEvent(event.id)}>
                    <Eye size={18} className="text-blue-500" />
                  </button>
                  <button onClick={() => onDeleteEvent(event.id)}>
                    <Trash2 size={18} className="text-red-500" />
                  </button>
                  {event.remainingTime === '0 Days' ? (
                    <button onClick={() => onBoostEvent(event.id)}>
                      <Rocket size={18} className="text-green-500" />
                    </button>
                  ) : (
                    <button onClick={() => onCancelEvent(event.id)}>
                      <X size={18} className="text-yellow-500" />
                    </button>
                  )}
                </div>
        </div>
      )}
    </div>
          );
        })}
        {/* {events.map((event) => {
        const isExpanded = expandedCard === event.id;
        return (
          <div
            key={event.id}
            className="bg-playli-primary-dark rounded-xl p-4 shadow-lg space-y-3 border border-gray-700 w-full max-w-sm mx-auto transition-all"
          >
           
            <div className="flex justify-between items-center">
              <div>
                <p className="text-white font-bold text-lg">{event.sport}</p>
                <p className="text-white text-sm">{event.date}</p>
              </div>
              <button
                onClick={() => toggleCard(event.id)}
                className={`text-sm px-4 py-1 rounded-md font-semibold ${
                  event.status === 'Active'
                    ? 'bg-blue-600 text-white'
                    : event.status === 'Completed'
                    ? 'bg-green-700 text-white'
                    : event.status === 'Cancelled'
                    ? 'bg-red-800 text-white'
                    : 'bg-gray-500 text-white'
                }`}
              >
                {isExpanded ? 'Hide Details' : 'View Details'}
              </button>
            </div>

          
            {isExpanded && (
              <div className="space-y-3 border-t border-gray-600 pt-3">
                <div>
                  <p className="text-sm text-playli-secondary">Event ID</p>
                  <p className="text-white font-medium">{event.id}</p>
                </div>

                <div>
                  <p className="text-sm text-playli-secondary">Event Plan Type</p>
                  <p className={`font-semibold ${getPlanColor(event.plan)}`}>{event.plan}</p>
                </div>

                <div>
                  <p className="text-sm text-playli-secondary">Remaining Time</p>
                  <p
                    className={
                      event.remainingTime === '0 Days'
                        ? 'text-green-500 font-semibold'
                        : 'text-white'
                    }
                  >
                    {event.remainingTime}
                  </p>
                </div>

                <div>
                  <p className="text-sm text-playli-secondary">Status</p>
                  <p className={`px-2 py-1 inline-block rounded text-sm ${getStatusColor(event.status)}`}>
                    {event.status}
                  </p>
                </div>

                <div className="flex items-center gap-4 pt-2">
                  {event.status.toLowerCase() === 'joined' && (
                    <button onClick={() => onChatEvent(event.id)}>
                      <MessageSquareText size={18} className="text-green-500" />
                    </button>
                  )}
                  <button onClick={() => onViewEvent(event.id)}>
                    <Eye size={18} className="text-blue-500" />
                  </button>
                  <button onClick={() => onDeleteEvent(event.id)}>
                    <Trash2 size={18} className="text-red-500" />
                  </button>
                  {event.remainingTime === '0 Days' ? (
                    <button onClick={() => onBoostEvent(event.id)}>
                      <Rocket size={18} className="text-green-500" />
                    </button>
                  ) : (
                    <button onClick={() => onCancelEvent(event.id)}>
                      <X size={18} className="text-yellow-500" />
                    </button>
                  )}
                </div>
              </div>
            )}
          </div>
        );
      })} */}
      </div>

      <Dialog open={isDeleteModalOpen} onOpenChange={setDeleteModalOpen}>
        <DialogContent className="sm:max-w-xl bg-playli-primary-dark border-0 p-4">
          <DialogHeader>
            <DialogTitle>Confirm Delete</DialogTitle>
          </DialogHeader>
          <div className="py-4">
            Are you sure you want to delete event {selectedEventId}?
          </div>
          <DialogFooter>
            <Button
              variant="secondary"
              onClick={() => setDeleteModalOpen(false)}
            >
              Cancel
            </Button>
            <Button
              variant="destructive"
              onClick={() => {
                if (selectedEventId) {
                  onDeleteEvent(selectedEventId);
                  setDeleteModalOpen(false);
                }
              }}
            >
              Delete
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </>
  );
}
