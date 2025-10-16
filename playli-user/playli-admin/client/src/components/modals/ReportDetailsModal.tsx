import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Label } from "@/components/ui/label";
import type { ReportWithData } from "@/lib/types";

interface ReportDetailsModalProps {
  report: ReportWithData | null;
  isOpen: boolean;
  onClose: () => void;
}

export default function ReportDetailsModal({ report, isOpen, onClose }: ReportDetailsModalProps) {
  if (!report) return null;

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-2xl h-[auto] bg-[#112032] ">
       <DialogHeader className="p-4 border-b border-gray-700">
          <DialogTitle className="text-xl font-semibold text-white">Report Details</DialogTitle>
        </DialogHeader>
        
        <div className="space-y-6">
          <img 
            src="https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=200&q=80" 
            alt="Event"
            className="w-full h-48 object-cover rounded-lg"
          />

          <div className="grid grid-cols-2 gap-6">
            <div>
              <Label className="text-gray-400 text-sm">Requested By :</Label>
              <p className="text-white font-medium">{report.reportedBy?.fullName || 'Unknown User'}</p>
            </div>
            <div>
              <Label className="text-gray-400 text-sm">Event Name :</Label>
              <p className="text-white font-medium">{report.event?.title || 'Unknown Event'}</p>
            </div>
            <div>
              <Label className="text-gray-400 text-sm">Organizer Name :</Label>
              <p className="text-white font-medium">Alex Miller</p>
            </div>
            <div>
              <Label className="text-gray-400 text-sm">Gender :</Label>
              <p className="text-white font-medium">{report.reportedBy?.gender || 'Not specified'}</p>
            </div>
            <div>
              <Label className="text-gray-400 text-sm">Location :</Label>
              <p className="text-white font-medium">
                {report.event?.location || '5219 Yoshiko Shoal, Hawaii, 08309, USA'}
              </p>
            </div>
            <div>
              <Label className="text-gray-400 text-sm">Reason :</Label>
              <p className="text-white font-medium">{report.reason || 'Not specified'}</p>
            </div>
          </div>

          <div>
            <Label className="text-gray-400 text-sm">Description :</Label>
            <p className="text-white mt-2">
              {report.description || 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo.'}
            </p>
          </div>
        </div>
      </DialogContent>
    </Dialog>
  );
}
