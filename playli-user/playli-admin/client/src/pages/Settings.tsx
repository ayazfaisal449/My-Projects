import { useState, useRef } from "react";
import { useQuery, useMutation, useQueryClient } from "@tanstack/react-query";
import { useForm } from "react-hook-form";
import { zodResolver } from "@hookform/resolvers/zod";
import { z } from "zod";
import {
  Camera,
  User as UserIcon,
  Lock,
  Crown,
  Eye,
  EyeOff,
  Edit,
  Trash2,
} from "lucide-react";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import {
  Form,
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from "@/components/ui/form";
import { useToast } from "@/hooks/use-toast";
import EditProfileModal from "@/components/modals/EditProfileModal";
import AddSubscriptionModal from "@/components/modals/AddSubscriptionModal";
import { apiRequest } from "@/lib/queryClient";
import type { User, Subscription } from "@shared/schema";
import { cn } from "@/lib/utils";
import EditSubscriptionModal from "@/components/modals/EditSubscriptionModal";

const passwordSchema = z
  .object({
    currentPassword: z.string().min(1, "Current password is required"),
    newPassword: z.string().min(8, "Password must be at least 8 characters"),
    confirmPassword: z.string().min(1, "Please confirm your password"),
  })
  .refine((data) => data.newPassword === data.confirmPassword, {
    message: "Passwords don't match",
    path: ["confirmPassword"],
  });

type PasswordFormData = z.infer<typeof passwordSchema>;

export default function Settings({ onUpload }: any) {
  const [activeTab, setActiveTab] = useState<
    "profile" | "password" | "subscription"
  >("profile");
  const [showEditProfile, setShowEditProfile] = useState(false);
  const [showAddSubscription, setShowAddSubscription] = useState(false);
    const [showEditSubscription, setShowEditSubscription] = useState(false);
  const [showPasswords, setShowPasswords] = useState({
    current: false,
    new: false,
    confirm: false,
  });
  const fileInputRef = useRef<HTMLInputElement>(null);
  const [previewUrl, setPreviewUrl] = useState<string | null>(null);

  const handleButtonClick = () => {
    fileInputRef.current?.click();
  };

  const handleFileChange = (event: React.ChangeEvent<HTMLInputElement>) => {
    const file = event.target.files?.[0];
    if (file) {
      const preview = URL.createObjectURL(file);
      setPreviewUrl(preview);
    }
  };

  const { toast } = useToast();
  const queryClient = useQueryClient();

  // Get current user (using first user as logged in user)
  const { data: users } = useQuery<User[]>({
    queryKey: ["/api/users"],
  });
  const currentUser = users?.[0]; // Josephin Water

  const { data: subscriptions } = useQuery<Subscription[]>({
    queryKey: ["/api/subscriptions"],
  });

  const subscriptionPlans: any[] = [
    { id: "1", name: "Light Boosted", features: "Lorem ipsum", price: "€1.99" },
    {
      id: "2",
      name: "Standard Boosted",
      features: "Lorem ipsum",
      price: "€4.99",
    },
    { id: "3", name: "Pro Boosted", features: "Lorem ipsum", price: "€8.99" },
  ];
  const passwordForm = useForm<PasswordFormData>({
    resolver: zodResolver(passwordSchema),
    defaultValues: {
      currentPassword: "",
      newPassword: "",
      confirmPassword: "",
    },
  });

  const updatePasswordMutation = useMutation({
    mutationFn: async (data: PasswordFormData) => {
      // In a real app, this would update the password
      await new Promise((resolve) => setTimeout(resolve, 1000));
      return data;
    },
    onSuccess: () => {
      toast({
        title: "Password updated",
        description: "Your password has been updated successfully.",
      });
      passwordForm.reset();
    },
    onError: () => {
      toast({
        title: "Error",
        description: "Failed to update password. Please try again.",
        variant: "destructive",
      });
    },
  });

  const deleteSubscriptionMutation = useMutation({
    mutationFn: async (id: number) => {
      await apiRequest("DELETE", `/api/subscriptions/${id}`);
    },
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ["/api/subscriptions"] });
      toast({
        title: "Subscription deleted",
        description: "The subscription plan has been deleted successfully.",
      });
    },
    onError: () => {
      toast({
        title: "Error",
        description: "Failed to delete subscription. Please try again.",
        variant: "destructive",
      });
    },
  });

  const onPasswordSubmit = (data: PasswordFormData) => {
    updatePasswordMutation.mutate(data);
  };

  const togglePasswordVisibility = (field: "current" | "new" | "confirm") => {
    setShowPasswords((prev) => ({
      ...prev,
      [field]: !prev[field],
    }));
  };

  const tabs = [
    { id: "profile" as const, label: "Profile Information", icon: UserIcon },
    { id: "password" as const, label: "Update Password", icon: Lock },
    { id: "subscription" as const, label: "Subscription", icon: Crown },
  ];

  return (
    <div className="p-6">
      <div className="flex flex-col lg:flex-row gap-6">
        {/* Settings Sidebar */}
        <div className="xl:w-80">
          <Card className="playli-secondary border-gray-700 p-6">
            <CardTitle className="text-xl font-semibold text-white">
              Settings
            </CardTitle>
            <CardContent className="p-6">
              <div className="text-center mb-6">
                <div className="relative inline-block">
                  <Avatar className="w-20 h-23 mx-auto rounded-full">
                    <AvatarImage
                      className="rounded"
                      src={
                        currentUser?.avatar ||
                        "https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?w=100&h=100&fit=crop&crop=face"
                      }
                      alt={currentUser?.fullName || "User"}
                    />
                    <AvatarFallback>
                      {currentUser?.fullName
                        ?.split(" ")
                        .map((n) => n[0])
                        .join("") || "JW"}
                    </AvatarFallback>
                  </Avatar>

                  {/* Hidden file input */}
                  <input
                    type="file"
                    accept="image/*"
                    ref={fileInputRef}
                    onChange={handleFileChange}
                    className="hidden"
                  />

                  <Button
                    size="sm"
                    onClick={handleButtonClick}
                    className="absolute bottom-0 right-0 bg-playli-accent hover:bg-playli-accent/90 text-white rounded-full w-6 h-6 p-0"
                  >
                    <Camera className="w-3 h-3" />
                  </Button>
                </div>

                <h3 className="text-lg font-semibold text-white mt-3">
                  {currentUser?.fullName || "Josephin Water"}
                </h3>
                <p className="text-gray-400 text-sm">
                  {currentUser?.email || "josephin@gmail.com"}
                </p>
              </div>

              <nav className="space-y-2">
                {tabs.map((tab) => {
                  const Icon = tab.icon;
                  return (
                    //
                    <Button
                      key={tab.id}
                      variant={activeTab === tab.id ? "default" : "ghost"}
                      className={`w-full justify-start space-x-3 px-4 py-3 rounded-lg ${
                        activeTab === tab.id
                          ? "bg-emerald-500 text-white"
                          : "text-slate-300 hover:bg-slate-700"
                      }`}
                      onClick={() => setActiveTab(tab.id)}
                    >
                      <Icon className="w-5 h-5" />
                      <span>{tab.label}</span>
                    </Button>
                  );
                })}
              </nav>
            </CardContent>
          </Card>
        </div>

        {/* Settings Content */}
        <div className="flex-1">
          {/* Profile Information Tab */}
          {activeTab === "profile" && (
            <Card className="playli-secondary border-gray-700 h-full">
              <CardHeader>
                <div className="flex items-center justify-between">
                  <CardTitle className="text-xl font-semibold text-white">
                    Profile Information
                  </CardTitle>
                  <Button
                    size="sm"
                    variant="ghost"
                    className="text-playli-accent hover:text-playli-accent/80"
                    onClick={() => setShowEditProfile(true)}
                  >
                    <Edit className="w-4 h-4" />
                  </Button>
                </div>
              </CardHeader>
              <CardContent>
                <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                  <div>
                    <Label className="text-gray-400 text-sm">Full Name :</Label>
                    <p className="text-white font-medium">
                      {currentUser?.fullName || "Josephin Water"}
                    </p>
                  </div>
                  <div>
                    <Label className="text-gray-400 text-sm">Email :</Label>
                    <p className="text-white font-medium">
                      {currentUser?.email || "josephin@gmail.com"}
                    </p>
                  </div>
                  <div>
                    <Label className="text-gray-400 text-sm">Gender :</Label>
                    <p className="text-white font-medium">
                      {currentUser?.gender || "Female"}
                    </p>
                  </div>
                  <div>
                    <Label className="text-gray-400 text-sm">
                      Phone Number :
                    </Label>
                    <p className="text-white font-medium">
                      {currentUser?.phoneNumber || "(307)187-8101"}
                    </p>
                  </div>
                  <div>
                    <Label className="text-gray-400 text-sm">
                      Date of Birth :
                    </Label>
                    <p className="text-white font-medium">
                      {currentUser?.dateOfBirth || "11/3/1998"}
                    </p>
                  </div>
                  <div>
                    <Label className="text-gray-400 text-sm">Address :</Label>
                    <p className="text-white font-medium">
                      {currentUser?.address || "1865 Lobello Light Suite 672"}
                    </p>
                  </div>
                </div>
              </CardContent>
            </Card>
          )}

          {/* Update Password Tab */}
          {activeTab === "password" && (
            <Card className="playli-secondary border-gray-700">
              <CardHeader>
                <CardTitle className="text-xl font-semibold text-white">
                  Update Password
                </CardTitle>
              </CardHeader>
              <CardContent>
                <Form {...passwordForm}>
                  <form
                    onSubmit={passwordForm.handleSubmit(onPasswordSubmit)}
                    className="space-y-6"
                  >
                    <FormField
                      control={passwordForm.control}
                      name="currentPassword"
                      render={({ field }) => (
                        <FormItem>
                          <FormLabel className="text-gray-400">
                            Current password :
                          </FormLabel>
                          <FormControl>
                            <div className="relative">
                              <Input
                                type={
                                  showPasswords.current ? "text" : "password"
                                }
                                placeholder="••••••••••••"
                                className="bg-gray-700 text-white border-gray-700 focus:border-gray-700   pr-10"
                                {...field}
                              />
                              <Button
                                type="button"
                                variant="ghost"
                                size="sm"
                                className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white"
                                onClick={() =>
                                  togglePasswordVisibility("current")
                                }
                              >
                                {showPasswords.current ? (
                                  <EyeOff className="w-4 h-4" />
                                ) : (
                                  <Eye className="w-4 h-4" />
                                )}
                              </Button>
                            </div>
                          </FormControl>
                          <FormMessage />
                        </FormItem>
                      )}
                    />

                    <FormField
                      control={passwordForm.control}
                      name="newPassword"
                      render={({ field }) => (
                        <FormItem>
                          <FormLabel className="text-gray-400">
                            New Password :
                          </FormLabel>
                          <FormControl>
                            <div className="relative">
                              <Input
                                type={showPasswords.new ? "text" : "password"}
                                placeholder="••••••••••••"
                                className="bg-gray-700 text-white border-gray-700 focus:border-gray-700   pr-10"
                                {...field}
                              />
                              <Button
                                type="button"
                                variant="ghost"
                                size="sm"
                                className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white"
                                onClick={() => togglePasswordVisibility("new")}
                              >
                                {showPasswords.new ? (
                                  <EyeOff className="w-4 h-4" />
                                ) : (
                                  <Eye className="w-4 h-4" />
                                )}
                              </Button>
                            </div>
                          </FormControl>
                          <FormMessage />
                        </FormItem>
                      )}
                    />

                    <FormField
                      control={passwordForm.control}
                      name="confirmPassword"
                      render={({ field }) => (
                        <FormItem>
                          <FormLabel className="text-gray-400">
                            Confirm New Password :
                          </FormLabel>
                          <FormControl>
                            <div className="relative">
                              <Input
                                type={
                                  showPasswords.confirm ? "text" : "password"
                                }
                                placeholder="••••••••••••"
                                className="bg-gray-700 text-white border-gray-700 focus:border-gray-700   pr-10"
                                {...field}
                              />
                              <Button
                                type="button"
                                variant="ghost"
                                size="sm"
                                className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white"
                                onClick={() =>
                                  togglePasswordVisibility("confirm")
                                }
                              >
                                {showPasswords.confirm ? (
                                  <EyeOff className="w-4 h-4" />
                                ) : (
                                  <Eye className="w-4 h-4" />
                                )}
                              </Button>
                            </div>
                          </FormControl>
                          <FormMessage />
                        </FormItem>
                      )}
                    />

                    <Card className="bg-gray-700 border-gray-600">
                      <CardContent className="p-4">
                        <h4 className="text-white font-medium mb-2">
                          Password requirements
                        </h4>
                        <p className="text-gray-400 text-sm mb-2">
                          Please follow this guide for a strong password:
                        </p>
                        <ul className="text-gray-400 text-sm space-y-1">
                          <li>Min 8 characters</li>
                          <li>Min 8 characters</li>
                          <li>One number (2 are recommended)</li>
                          <li>Change it often</li>
                        </ul>
                      </CardContent>
                    </Card>

                    <div className="flex justify-end">
                      <Button
                        type="submit"
                        className="bg-emerald-500 text-white"
                        disabled={updatePasswordMutation.isPending}
                      >
                        {updatePasswordMutation.isPending
                          ? "Saving..."
                          : "Save Changes"}
                      </Button>
                    </div>
                  </form>
                </Form>
              </CardContent>
            </Card>
          )}

          {/* Subscription Tab */}
          {activeTab === "subscription" && (
            <Card className="playli-secondary border-gray-700">
              <CardHeader>
                <div className="flex items-center justify-between">
                  <CardTitle className="text-xl font-semibold text-white">
                    Subscription
                  </CardTitle>
                  <Button
                    className="bg-emerald-500 text-white"
                    onClick={() => setShowAddSubscription(true)}
                  >
                    Add Subscription Plan
                  </Button>
                </div>
              </CardHeader>
              <CardContent>
                {/* <div className="overflow-x-auto">
                  <Table>
                    <TableHeader>
                      <TableRow className="border-b border-gray-700">
                        <TableHead className="text-gray-400">Plan Name</TableHead>
                        <TableHead className="text-gray-400">Features</TableHead>
                        <TableHead className="text-gray-400">Price</TableHead>
                        <TableHead className="text-gray-400">Action</TableHead>
                      </TableRow>
                    </TableHeader>
                    <TableBody>
                      {subscriptions?.map((subscription) => (
                        <TableRow key={subscription.id} className="border-b border-gray-700">
                          <TableCell className="text-white">{subscription.planName}</TableCell>
                          <TableCell className="text-gray-300">{subscription.features}</TableCell>
                          <TableCell className="text-white">€{subscription.price}</TableCell>
                          <TableCell>
                            <div className="flex items-center space-x-2">
                              <Button
                                size="sm"
                                variant="ghost"
                                className="text-gray-400 hover:text-white"
                              >
                                <Eye className="w-4 h-4" />
                              </Button>
                              <Button
                                size="sm"
                                variant="ghost"
                                className="text-gray-400 hover:text-red-400"
                                onClick={() => deleteSubscriptionMutation.mutate(subscription.id)}
                                disabled={deleteSubscriptionMutation.isPending}
                              >
                                <Trash2 className="w-4 h-4" />
                              </Button>
                            </div>
                          </TableCell>
                        </TableRow>
                      ))}
                    </TableBody>
                  </Table>
                </div> */}
                <div className="overflow-x-auto">
                  <Table className="w-full">
                    <TableHeader style={{ backgroundColor: "#16db6521" }}>
                      <TableRow className="border-b border-gray-600">
                        <TableHead className="text-left py-4 px-6 font-medium text-gray-200">
                          Plan Name
                        </TableHead>
                        <TableHead className="text-left py-4 px-6 font-medium text-gray-200">
                          Features
                        </TableHead>
                        <TableHead className="text-left py-4 px-6 font-medium text-gray-200">
                          Price
                        </TableHead>
                        <TableHead className="text-left py-4 px-6 font-medium text-gray-200">
                          Action
                        </TableHead>
                      </TableRow>
                    </TableHeader>
                    <TableBody>
                      {subscriptionPlans.map((plan, index) => (
                        <TableRow
                          key={plan.id}
                          className={cn(
                            "hover:bg-gray-700 transition-colors duration-200",
                            index < subscriptionPlans.length - 1 &&
                              "border-b border-gray-700"
                          )}
                        >
                          <TableCell className="py-4 px-6">
                            <span className="font-medium text-white">
                              {plan.name}
                            </span>
                          </TableCell>
                          <TableCell className="py-4 px-6">
                            <span className="text-gray-400">
                              {plan.features}
                            </span>
                          </TableCell>
                          <TableCell className="py-4 px-6">
                            <span className="font-semibold text-white">
                              {plan.price}
                            </span>
                          </TableCell>
                          <TableCell className="py-4 px-6">
                            <div className="flex items-center space-x-2">
                              <Button  onClick={() => setShowEditSubscription(true)}
                                variant="ghost"
                                size="sm"
                                className="p-2 hover:bg-green-600 transition-colors duration-200 text-green-400"
                              >
                                <Eye className="w-4 h-4"  />
                              </Button>
                              <Button
                                variant="ghost"
                                size="sm"
                                className="p-2 hover:bg-red-600 transition-colors duration-200 text-red-400"
                              >
                                <Trash2 className="w-4 h-4" />
                              </Button>
                            </div>
                          </TableCell>
                        </TableRow>
                      ))}
                    </TableBody>
                  </Table>
                </div>
              </CardContent>
            </Card>
          )}
        </div>
      </div>

      <EditProfileModal
        user={currentUser || null}
        isOpen={showEditProfile}
        onClose={() => setShowEditProfile(false)}
      />

      <AddSubscriptionModal
        isOpen={showAddSubscription}
        onClose={() => setShowAddSubscription(false)}
      />

      <EditSubscriptionModal
      
        isOpen={showEditSubscription}
        onClose={() => setShowEditSubscription(false)}
      />
    </div>
  );
}
