import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import { Tooltip, TooltipContent, TooltipTrigger } from "@/components/ui/tooltip";
import { Event } from "@/lib/types";
import { Trash2, Eye, Ban, MessageCircle, GalleryThumbnails } from "lucide-react";

interface DataTableProps {
  events: Event[];
  showOrganizer?: boolean;
  onDeleteEvent?: (eventId: string) => void;
  onViewEvent?: (eventId: string) => void;
  onCancelEvent?: (eventId: string) => void;
  onChatEvent?: (eventId: string) => void;
  onBoostEvent?: (eventId: string) => void;
  currentTab?: string;
}

const getStatusVariant = (status: string) => {
  switch (status.toLowerCase()) {
    case 'active':
      return 'default';
    case 'completed':
      return 'secondary';
    case 'cancelled':
      return 'destructive';
    case 'pending':
      return 'outline';
    case 'rejected':
      return 'destructive';
    case 'requested':
      return 'outline';
    default:
      return 'default';
  }
};

const getPlanTypeComponent = (planType: string, eventId: string, onBoostEvent?: (eventId: string) => void) => {
  if (planType === 'Benefits Of Boosting') {
    return (
      <Button
        variant="outline"
        size="sm"
        className="bg-gray-600 hover:bg-gray-500 text-white border-gray-600"
        onClick={() => onBoostEvent?.(eventId)}
      >
        {planType}
      </Button>
    );
  }
  
  const getVariant = () => {
    switch (planType.toLowerCase()) {
      case 'pro boosted':
        return 'bg-playli-accent/20 text-playli-accent';
      case 'standard boosted':
        return 'bg-yellow-500/20 text-yellow-400';
      case 'light boosted':
        return 'bg-green-500/20 text-green-400';
      case 'no boosted':
        return 'bg-red-500/20 text-red-400';
      default:
        return 'bg-gray-500/20 text-gray-400';
    }
  };

  return (
    <Badge variant="outline" className={`${getVariant()} border-none`}>
      {planType}
    </Badge>
  );
};

export function DataTable({ 
  events, 
  showOrganizer = false, 
  onDeleteEvent, 
  onViewEvent, 
  onCancelEvent, 
  onChatEvent,
  onBoostEvent,
  currentTab
}: DataTableProps) {
  return (
    <div className="rounded-lg overflow-hidden">
      <div className="overflow-x-auto">
        <Table>
          <TableHeader className={currentTab === 'your-events' ? 'bg-green-500/20' : 'bg-green-500/20'}>
            <TableRow className="border-b border-gray-700 hover:bg-transparent">
              <TableHead className="text-playli-secondary font-medium">Event ID</TableHead>
              <TableHead className="text-playli-secondary font-medium">Event Name</TableHead>
              <TableHead className="text-playli-secondary font-medium">Sports Type</TableHead>
              <TableHead className="text-playli-secondary font-medium">Event Date</TableHead>
              {showOrganizer && (
                <TableHead className="text-playli-secondary font-medium">Organizer Name</TableHead>
              )}
              <TableHead className="text-playli-secondary font-medium">Event Plan Type</TableHead>
              <TableHead className="text-playli-secondary font-medium">Remaining Time</TableHead>
              <TableHead className="text-playli-secondary font-medium">Event Status</TableHead>
              <TableHead className="text-playli-secondary font-medium">Action</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody className={currentTab === 'your-events' ? 'bg-playli-primary-dark' : 'bg-playli-primary-dark'}>
            {events.map((event) => (
              <TableRow 
                key={event.id} 
                className={`border-b border-gray-700 transition-colors ${
                  currentTab === 'your-events' 
                    ? 'bg-playli-primary-dark' 
                    : 'hover:bg-playli-primary-dark'
                }`}
              >
                <TableCell className="text-white font-mono text-sm">{event.id}</TableCell>
                <TableCell className="text-white">{event.name}</TableCell>
                <TableCell className="text-white">{event.sportsType}</TableCell>
                <TableCell className="text-white">{event.eventDate}</TableCell>
                {showOrganizer && (
                  <TableCell className="text-white">
                    <div className="flex items-center space-x-2">
                      <img 
                        src={event.organizer?.avatar} 
                        alt={event.organizer?.name}
                        className="w-8 h-8 rounded-full"
                      />
                      <span>{event.organizer?.name}</span>
                    </div>
                  </TableCell>
                )}
                <TableCell>
                  {getPlanTypeComponent(event.planType, event.id, onBoostEvent)}
                </TableCell>
                <TableCell className="text-white">{event.remainingTime}</TableCell>
                <TableCell>
                  <Badge 
                    variant={getStatusVariant(event.status)}
                    className={`
                      ${event.status.toLowerCase() === 'active' ? 'bg-blue-500/20 text-blue-400 rounded-lg' : ''}
                      ${event.status.toLowerCase() === 'completed' ? 'bg-green-500/20 text-green-400 rounded-lg' : ''}
                      ${event.status.toLowerCase() === 'cancelled' ? 'bg-red-500/20 text-red-400 rounded-lg' : ''}
                      ${event.status.toLowerCase() === 'pending' ? 'bg-yellow-500/20 text-yellow-400 rounded-lg' : ''}
                      ${event.status.toLowerCase() === 'rejected' ? 'bg-red-500/20 text-red-400 rounded-lg' : ''}
                      ${event.status.toLowerCase() === 'requested' ? 'bg-purple-500/20 text-purple-400 rounded-lg' : ''}
                      border-none
                    `}
                  >
                    {event.status}
                  </Badge>
                </TableCell>
                <TableCell>
                  <div className="flex items-center ">
                 
                    
                    {event.status === 'Completed' && onChatEvent && (
                      <Tooltip>
                        <TooltipTrigger asChild>
                          <Button
                            variant="ghost"
                            size="sm"
                            className="p-2 text-blue-400 hover:bg-blue-500/20"
                            onClick={() => onChatEvent(event.id)}
                          >
                            <MessageCircle className="h-4 w-4" />
                          </Button>
                        </TooltipTrigger>
                        <TooltipContent>
                          <p>Chat</p>
                        </TooltipContent>
                      </Tooltip>
                    )}
                    
                  

                    {onViewEvent && (
                      <Tooltip>
                        <TooltipTrigger asChild>
                          <Button
                            variant="ghost"
                            size="sm"
                            className="p-2 text-blue-400 hover:bg-blue-500/20"
                            onClick={() => onViewEvent(event.id)}
                          >
                            <Eye className="h-4 w-4" />
                          </Button>
                        </TooltipTrigger>
                        <TooltipContent>
                          <p>View</p>
                        </TooltipContent>
                      </Tooltip>
                    )}
                      {(event.status !== 'Completed' || !onChatEvent) && onDeleteEvent && (
                      <Tooltip>
                        <TooltipTrigger asChild>
                          <Button
                            variant="ghost"
                            size="sm"
                            className="p-2 text-red-400 hover:bg-red-500/20"
                            onClick={() => onDeleteEvent(event.id)}
                          >
                            <Trash2 className="h-4 w-4" />
                          </Button>
                        </TooltipTrigger>
                        <TooltipContent>
                          <p>Delete</p>
                        </TooltipContent>
                      </Tooltip>
                    )}
                       {event.status === 'Active' && onCancelEvent && (
                      <Tooltip>
                        <TooltipTrigger asChild>
                          <Button
                            variant="ghost"
                            size="sm"
                            className="p-2 text-yellow-400 hover:bg-yellow-500/20"
                            onClick={() => onCancelEvent(event.id)}
                          >
                            <Ban className="h-4 w-4" />
                          </Button>
                        </TooltipTrigger>
                        <TooltipContent>
                          <p>Cancel</p>
                        </TooltipContent>
                      </Tooltip>
                    )}  
                  </div>

                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
      </div>
    </div>
  );
}
