import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import { Eye } from "lucide-react";
import {
  Tooltip,
  TooltipTrigger,
  TooltipContent,
} from "@/components/ui/tooltip";
import { useState } from "react";
type RequestedEvent = {
  id: string;
  name: string;
  sport: string;
  date: string;
  location: string;
  noOfRequests: number;
};

type Props = {
  events: RequestedEvent[];
  onViewEvent: (id: string) => void;
};

export function RequestedEventsTable({ events, onViewEvent }: Props) {
  const [expandedId, setExpandedId] = useState(null);

  const toggleCard = (id: any) => {
    setExpandedId((prev) => (prev === id ? null : id));
  };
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
              <TableHead className="text-white">Event Location</TableHead>
              <TableHead className="text-white">No of Requests</TableHead>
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
                <TableCell className="text-white">{event.location}</TableCell>
                <TableCell className="text-white">
                  {String(event.noOfRequests).padStart(2, "0")}
                </TableCell>
                <TableCell>
                  <Tooltip>
                    <TooltipTrigger asChild>
                      <button onClick={() => onViewEvent(event.id)}>
                        <Eye size={18} className="text-blue-500 " />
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
      <div className="block md:hidden space-y-4">
        {events.map((event) => (
          <div
            key={event.id}
            className="bg-[#0C1C2E] rounded-2xl p-4 border border-gray-700 text-white p-4 rounded-xl shadow-md relative"
          >
            {/* Always visible: Event ID, Name, Sport */}
            <p className="text-sm font-semibold">Event ID: {event.id}</p>
            <h4 className="text-base font-bold">Event Name: {event.name}</h4>
            <p className="text-sm text-playli-secondary">
              Sport: <span className="text-white">{event.sport}</span>
            </p>

            {/* Toggle button */}
            <div className="mt-2">
              <button
                onClick={() => toggleCard(event.id)}
                className="text-sm text-blue-400 underline"
              >
                {expandedId === event.id ? "Hide Details" : "View Details"}
              </button>
            </div>

            {/* Expanded Details */}
            {expandedId === event.id && (
              <div className="mt-3 border-t border-white/10 pt-3 space-y-2 text-sm">
                <p>
                  <strong>Date:</strong> {event.date}
                </p>
                <p>
                  <strong>Location:</strong> {event.location}
                </p>
                <p>
                  <strong>No of Requests:</strong>{" "}
                  {String(event.noOfRequests || "00").padStart(2, "0")}
                </p>
                <div className="flex items-center gap-3 pt-2">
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
