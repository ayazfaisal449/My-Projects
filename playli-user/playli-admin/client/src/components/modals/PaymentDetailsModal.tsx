import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import { Label } from "@/components/ui/label";
import type { PaymentWithUser } from "@/lib/types";

interface PaymentDetailsModalProps {
  payment: PaymentWithUser | null;
  isOpen: boolean;
  onClose: () => void;
}

export default function PaymentDetailsModal({ payment, isOpen, onClose }: PaymentDetailsModalProps) {
  if (!payment) return null;

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-2xl h-[450px] bg-[#112032] ">
               <DialogHeader className="p-4 border-b border-gray-700">
          <DialogTitle className="text-xl font-semibold text-white">Payment Details</DialogTitle>
        </DialogHeader>
       
        <div className="space-y-6">
          <div className="flex items-center space-x-4">
            <Avatar className="w-15 h-15">
              <AvatarImage src={payment.user?.avatar || undefined} alt={payment.user?.fullName} />
              <AvatarFallback className="bg-gray-600">
                {payment.user?.fullName?.split(' ').map(n => n[0]).join('') || 'U'}
              </AvatarFallback>
            </Avatar>
            <div>
              <h4 className="text-white font-semibold">{payment.user?.fullName || 'Unknown User'}</h4>
              <p className="text-gray-400 capitalize">{payment.user?.role || 'Organizer'}</p>
            </div>
          </div>

          <div className="grid grid-cols-2 gap-6">
            <div>
              <Label className="text-white font-medium ">Payment Type :</Label>
              <p className="text-gray-400 text-sm">{payment.paymentType}</p>
            </div>
            <div>
              <Label className="text-white font-medium ">Payment Method :</Label>
              <p className="text-gray-400 text-sm">{payment.paymentMethod}</p>
            </div>
            <div>
              <Label className="text-white font-medium ">Start Date:</Label>
              <p className="text-gray-400 text-sm">
                {payment.startDate ? new Date(payment.startDate).toLocaleDateString() : 'N/A'}
              </p>
            </div>
            <div>
              <Label className="text-white font-medium ">End Date:</Label>
              <p className="text-gray-400 text-sm">
                {payment.endDate ? new Date(payment.endDate).toLocaleDateString() : 'N/A'}
              </p>
            </div>
          </div>

          <div>
            <Label className="text-gray-400 text-sm">Total Payment :</Label>
            <p className="text-playli-accent text-3xl font-bold">€1.99</p>
          </div>
        </div>
      </DialogContent>
    </Dialog>
  );
}
