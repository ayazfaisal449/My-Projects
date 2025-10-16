import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import { Eye, MessageSquareText, Trash2, XCircle } from "lucide-react";
import { Event } from "@/lib/types";
import {
  Tooltip,
  TooltipContent,
  TooltipTrigger,
} from "@/components/ui/tooltip";
import { useState } from "react";
type Props = {
  events: Event[];
  onViewEvent: (id: string) => void;
  onChatEvent: (id: string) => void;
};

export function AllEventsTable({ events, onViewEvent, onChatEvent }: Props) {
  const getStatusStyle = (status: string) => {
    switch (status.toLowerCase()) {
      case "accepted":
        return "bg-emerald-600 text-white";
      case "joined":
        return "bg-sky-600 text-white";
      case "pending":
        return "bg-yellow-500 text-white";
      case "rejected":
        return "bg-red-600 text-white";
      case "requested":
        return "bg-fuchsia-700 text-white";
      default:
        return "bg-gray-500 text-white";
    }
  };
  const [expandedId, setExpandedId] = useState(null);

  const toggleCard = (id: any) => {
    setExpandedId((prev) => (prev === id ? null : id));
  };

  return (
    <>
      {/* Desktop Table View */}
      <div className="hidden md:block">
        <Table>
          <TableHeader className="bg-green-500/20">
            <TableRow>
              <TableHead className="text-white">Event ID</TableHead>
              <TableHead className="text-white">Event Name</TableHead>
              <TableHead className="text-white">Sports Type</TableHead>
              <TableHead className="text-white">Event Date</TableHead>
              <TableHead className="text-white">Organizer Name</TableHead>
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
                <TableCell className="text-white flex items-center gap-2">
                  <img
                    src={event.organizer.avatar}
                    alt={event.organizer.name}
                    className="w-6 h-6 rounded-full"
                  />
                  {event.organizer.name}
                </TableCell>
                <TableCell>
                  <span
                    className={`px-3 py-1 rounded-md text-sm ${getStatusStyle(
                      event.alleventstatus
                    )}`}
                  >
                    {event.alleventstatus}
                  </span>
                </TableCell>
                <TableCell className="flex gap-2 items-center">
                  {["joined", "accepted"].includes(
                    event.alleventstatus.toLowerCase()
                  ) && (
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
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
      </div>

      {/* Mobile Card View */}
      <div className="block md:hidden space-y-4">
        {events.map((event) => (
          <div
            key={event.id}
            className="bg-[#0C1C2E] rounded-2xl p-4 border border-gray-700 text-white p-4 rounded-xl shadow-md relative"
          >
            {/* Always visible part */}
            <p className="text-sm font-semibold"> {event.id}</p>
            <h4 className="text-lg font-bold">{event.name}</h4>
            <p className="text-sm text-playli-secondary">
              Sport Type: <span className="text-white">{event.sport}</span>
            </p>

            {/* View Details button */}
            <div className="mt-2">
              <button
                onClick={() => toggleCard(event.id)}
                className="text-sm text-blue-400 underline"
              >
                {expandedId === event.id ? "Hide Details" : "View Details"}
              </button>
            </div>

            {/* Conditionally expanded section */}
            {expandedId === event.id && (
              <div className="mt-3 border-t border-white/10 pt-3 space-y-2 text-sm">
                <p>
                  <strong>Date:</strong> {event.date}
                </p>
                <p className="flex items-center gap-2">
                  <strong>Organizer:</strong>
                  <img
                    src={event.organizer.avatar}
                    alt={event.organizer.name}
                    className="w-5 h-5 rounded-full"
                  />
                  {event.organizer.name}
                </p>
                <p>
                  <strong>Status:</strong>{" "}
                  <span
                    className={`px-2 py-1 rounded text-white text-xs ${getStatusStyle(
                      event.alleventstatus
                    )}`}
                  >
                    {event.alleventstatus}
                  </span>
                </p>

                {/* Action icons */}
                <div className="flex gap-3 pt-2">
                  <button onClick={() => onChatEvent(event.id)}>
                    <MessageSquareText size={18} className="text-green-500" />
                  </button>
                  <button onClick={() => onViewEvent(event.id)}>
                    <Eye size={18} className="text-blue-500" />
                  </button>
                </div>
              </div>
            )}
          </div>
        ))}
      </div>
    </>
  );
}
