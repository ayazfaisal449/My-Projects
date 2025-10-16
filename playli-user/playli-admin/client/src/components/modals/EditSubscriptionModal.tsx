import { useForm } from "react-hook-form";
import { zodResolver } from "@hookform/resolvers/zod";
import { useMutation, useQueryClient } from "@tanstack/react-query";
import { z } from "zod";
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Textarea } from "@/components/ui/textarea";
import { Form, FormControl, FormField, FormItem, FormLabel, FormMessage } from "@/components/ui/form";
import { useToast } from "@/hooks/use-toast";
import { apiRequest } from "@/lib/queryClient";

const addSubscriptionSchema = z.object({
  planName: z.string().min(1, "Plan name is required"),
  price: z.string().min(1, "Price is required").regex(/^\d+(\.\d{1,2})?$/, "Invalid price format"),
  duration: z.string().min(1, "Duration is required"),
  features: z.string().min(1, "Features are required"),
});

type AddSubscriptionFormData = z.infer<typeof addSubscriptionSchema>;

interface EditSubscriptionModalProps {
  isOpen: boolean;
  onClose: () => void;
}

export default function EditSubscriptionModal({ isOpen, onClose }: EditSubscriptionModalProps) {
  const { toast } = useToast();
  const queryClient = useQueryClient();

  const form = useForm<AddSubscriptionFormData>({
    resolver: zodResolver(addSubscriptionSchema),
    defaultValues: {
      planName: "",
      price: "",
      duration: "",
      features: "",
    },
  });

  const addSubscriptionMutation = useMutation({
    mutationFn: async (data: AddSubscriptionFormData) => {
      const response = await apiRequest("POST", "/api/subscriptions", data);
      return response.json();
    },
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ["/api/subscriptions"] });
      toast({
        title: "Subscription added",
        description: "The subscription plan has been added successfully.",
      });
      form.reset();
      onClose();
    },
    onError: () => {
      toast({
        title: "Error",
        description: "Failed to add subscription plan. Please try again.",
        variant: "destructive",
      });
    },
  });

  const onSubmit = (data: AddSubscriptionFormData) => {
    addSubscriptionMutation.mutate(data);
  };

  const handleClose = () => {
    form.reset();
    onClose();
  };

  return (
    <Dialog open={isOpen} onOpenChange={handleClose}>
      <DialogContent className="sm:max-w-2xl h-[450px] bg-[#112032]  ">
    <DialogHeader className="p-4 border-b border-gray-700">
          <DialogTitle className="text-xl font-semibold text-white">Edit Subscription Plan</DialogTitle>
        </DialogHeader>

        <Form {...form}>
          <form onSubmit={form.handleSubmit(onSubmit)} className="space-y-6">
            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
              <FormField
                control={form.control}
                name="planName"
                render={({ field }) => (
                  <FormItem>
                    <FormLabel className="text-gray-400">Plan Name</FormLabel>
                    <FormControl>
                      <Input
                        placeholder="Enter"
                        className="bg-gray-700 text-white border-gray-700 focus:border-gray-700"
                        {...field}
                      />
                    </FormControl>
                    <FormMessage />
                  </FormItem>
                )}
              />

              <FormField
                control={form.control}
                name="price"
                render={({ field }) => (
                  <FormItem>
                    <FormLabel className="text-gray-400">Price</FormLabel>
                    <FormControl>
                      <Input
                        placeholder="Enter"
                        className="bg-gray-700 text-white border-gray-700 focus:border-gray-700"
                        {...field}
                      />
                    </FormControl>
                    <FormMessage />
                  </FormItem>
                )}
              />
            </div>

            <FormField
              control={form.control}
              name="duration"
              render={({ field }) => (
                <FormItem>
                  <FormLabel className="text-gray-400">Duration</FormLabel>
                  <FormControl>
                    <Input
                      placeholder="Enter"
                      className="bg-gray-700 text-white border-gray-700 focus:border-gray-700"
                      {...field}
                    />
                  </FormControl>
                  <FormMessage />
                </FormItem>
              )}
            />

            <FormField
              control={form.control}
              name="features"
              render={({ field }) => (
                <FormItem>
                  <FormLabel className="text-gray-400">Features</FormLabel>
                   <FormControl>
                    <Input
                      placeholder="Enter"
                      className="bg-gray-700 text-white border-gray-700 focus:border-gray-700"
                      {...field}
                    />
                  </FormControl>
                  <FormMessage />
                </FormItem>
              )}
            />
<Button
  type="submit"
  className="block w-full max-w-xs mx-auto bg-emerald-500 text-white"
  disabled={addSubscriptionMutation.isPending}
>
  {addSubscriptionMutation.isPending ? "Adding..." : "Save Changes"}
</Button>
          </form>
        </Form>
      </DialogContent>
    </Dialog>
  );
}
