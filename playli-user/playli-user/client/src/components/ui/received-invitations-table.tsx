import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import { CheckCircle, XCircle } from "lucide-react";
import { Tooltip, TooltipTrigger, TooltipContent } from "@/components/ui/tooltip";
import { useState } from "react";
type Invitation = {
  id: string;
  name: string;
  sport: string;
  date: string;
  location: string;
  organizer: {
    name: string;
    avatar: string;
  };
};

type Props = {
  invitations: Invitation[];
  onAccept: (id: string) => void;
  onReject: (id: string) => void;
};


export function ReceivedInvitationsTable({
  invitations,
  onAccept,
  onReject,
}: Props) {

const [expandedId, setExpandedId] = useState(null);

  const toggleCard = (id:any) => {
    setExpandedId(prev => (prev === id ? null : id));
  };


  return (
    <> 
    <div className="hidden md:block">
       <Table>
     <TableHeader className='bg-green-500/20'>
        <TableRow>
          <TableHead className="text-white">Event ID</TableHead>
          <TableHead className="text-white">Event Name</TableHead>
          <TableHead className="text-white">Sports Type</TableHead>
          <TableHead className="text-white">Event Date</TableHead>
          <TableHead className="text-white">Organizer Name</TableHead>
          <TableHead className="text-white">Event Location</TableHead>
          <TableHead className="text-white">Action</TableHead>
        </TableRow>
      </TableHeader>
      <TableBody>
        {invitations.map((event) => (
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
            <TableCell className="text-white">{event.location}</TableCell>
            <TableCell className="flex gap-2 items-center">
              <Tooltip>
                <TooltipTrigger asChild>
                  <button>
                    <CheckCircle size={20} className="text-green-500" />
                  </button>
                </TooltipTrigger>
                <TooltipContent>
                  <p>Accept</p>
                </TooltipContent>
              </Tooltip>
              <Tooltip>
                <TooltipTrigger asChild>
                  <button >
                    <XCircle size={20} className="text-red-500" />
                  </button>
                </TooltipTrigger>
                <TooltipContent>
                  <p>Reject</p>
                </TooltipContent>
              </Tooltip>
            </TableCell>
          </TableRow>
        ))}
      </TableBody>
    </Table>
    </div>
    <div className="block md:hidden space-y-4">
      {invitations.map((event) => (
        <div key={event.id} className="bg-[#0C1C2E] rounded-2xl p-4 border border-gray-700 text-white p-4 rounded-xl shadow-md">
          {/* Initial View */}
          <p className="text-sm font-semibold">Event ID: {event.id}</p>
          <p className="text-base font-bold">Event Name: {event.name}</p>
          <p className="text-sm text-playli-secondary">
            Sport: <span className="text-white">{event.sport}</span>
          </p>

          <div className="mt-2">
            <button
              onClick={() => toggleCard(event.id)}
              className="text-sm text-blue-400 underline"
            >
              {expandedId === event.id ? "Hide Details" : "View Details"}
            </button>
          </div>

          {/* Expanded View */}
          {expandedId === event.id && (
            <div className="mt-3 border-t border-white/10 pt-3 space-y-2 text-sm">
              <p><strong>Date:</strong> {event.date}</p>
              <p className="flex items-center gap-2">
                <strong>Organizer:</strong>
                <img
                  src={event.organizer.avatar}
                  alt={event.organizer.name}
                  className="w-5 h-5 rounded-full"
                />
                {event.organizer.name}
              </p>
              <p><strong>Location:</strong> {event.location}</p>

              <div className="flex gap-4 pt-2">
                <button>
                  <CheckCircle size={20} className="text-green-500" />
                </button>
                <button>
                  <XCircle size={20} className="text-red-500" />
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
