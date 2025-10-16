import { useState } from "react";
import { Dialog, DialogContent, DialogHeader } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import { Checkbox } from "@/components/ui/checkbox";
import { ArrowLeft, X, Calendar, ChevronDown } from "lucide-react";

interface CreateEventModalProps {
  isOpen: boolean;
  onClose: () => void;
  onCreateEvent: (eventData: any) => void;
}

export function CreateEventModal({
  isOpen,
  onClose,
  onCreateEvent,
}: CreateEventModalProps) {
  const [formData, setFormData] = useState({
    eventName: "",
    sportsTypes: [] as string[],
    requiredUsers: "",
    location: "",
    city: "",
    country: "",
    state: "",
    zipcode: "",
    ageRange: "",
    startDate: "",
    endDate: "",
    eventTime: "",
    gender: "",
    eventType: "",
    team: "",
    description: "",
  });

  const sportsOptions = [
    "Basketball",
    "Football",
    "Tennis",
    "Volleyball",
    "Cricket",
  ];

  const ageRanges = ["18 - 20", "21 - 23", "24 - 26"];
  const genders = ["Male", "Female"];
  const eventTypes = ["Private", "Public"];
  const teams = ["location 1", "Location 2"];

  const handleSportsTypeChange = (sport: string, checked: boolean) => {
    if (checked) {
      setFormData((prev) => ({
        ...prev,
        sportsTypes: [...prev.sportsTypes, sport],
      }));
    } else {
      setFormData((prev) => ({
        ...prev,
        sportsTypes: prev.sportsTypes.filter((s) => s !== sport),
      }));
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    onCreateEvent(formData);
    onClose();
    // Reset form
    setFormData({
      eventName: "",
      sportsTypes: [],
      requiredUsers: "",
      location: "",
      city: "",
      country: "",
      state: "",
      zipcode: "",
      ageRange: "",
      startDate: "",
      endDate: "",
      eventTime: "",
      gender: "",
      eventType: "",
      team: "",
      description: "",
    });
  };

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="bg-playli-primary-dark border-gray-700 text-white max-w-2xl max-h-[80vh] overflow-y-auto">
        <DialogHeader className="flex flex-row items-center justify-between mb-6">
          <div className="flex items-center space-x-2">
            <ArrowLeft className="h-5 w-5 text-playli-secondary" />
            <h2 className="text-2xl font-semibold text-white font-poppins">
              Create Event
            </h2>
          </div>
          <Button
            variant="ghost"
            size="sm"
            className="text-playli-secondary hover:text-white"
            onClick={onClose}
          >
            <X className="h-4 w-4" />
          </Button>
        </DialogHeader>

        <form onSubmit={handleSubmit} className="space-y-6">
          <div className="grid md:grid-cols-3 gap-6">
            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                Event Name
              </Label>
              <Input
                type="text"
                placeholder="Enter"
                value={formData.eventName}
                onChange={(e) =>
                  setFormData((prev) => ({
                    ...prev,
                    eventName: e.target.value,
                  }))
                }
                className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
              />
            </div>

            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                Sports Type
              </Label>
              <Select>
                <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                  <SelectValue placeholder="Select" />
                </SelectTrigger>
                <SelectContent className="bg-playli-primary-dark border-gray-600">
                  {sportsOptions.map((sport) => (
                    <SelectItem
                      key={sport}
                      value={sport}
                      className="text-white"
                    >
                      {sport}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>

              <div className="mt-2 space-y-2">
                {sportsOptions.map((sport) => (
                  <label
                    key={sport}
                    className="flex items-center space-x-3 text-sm"
                  >
                    <Checkbox
                      checked={formData.sportsTypes.includes(sport)}
                      // onCheckedChange={(checked) =>
                      //   handleSportsTypeChange(sport, checked as boolean)
                      // }
                      className="border-gray-600 text-playli-accent"
                    />
                    <span
                      className={
                        formData.sportsTypes.includes(sport)
                          ? "text-playli-accent"
                          : "text-white"
                      }
                    >
                      {sport}
                    </span>
                  </label>
                ))}
              </div>
            </div>

            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                Number of Required Users
              </Label>
              <Input
                type="number"
                placeholder="Enter"
                value={formData.requiredUsers}
                onChange={(e) =>
                  setFormData((prev) => ({
                    ...prev,
                    requiredUsers: e.target.value,
                  }))
                }
                className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
              />
            </div>
          </div>

          <div className="grid md:grid-cols-3 gap-6">
            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                Location
              </Label>
              <Input
                type="text"
                placeholder="Enter"
                value={formData.location}
                onChange={(e) =>
                  setFormData((prev) => ({ ...prev, location: e.target.value }))
                }
                className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
              />
            </div>
            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                City
              </Label>
              <Input
                type="text"
                placeholder="Enter"
                value={formData.city}
                onChange={(e) =>
                  setFormData((prev) => ({ ...prev, city: e.target.value }))
                }
                className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
              />
            </div>
            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                Country
              </Label>
              <Input
                type="text"
                placeholder="Enter"
                value={formData.country}
                onChange={(e) =>
                  setFormData((prev) => ({ ...prev, country: e.target.value }))
                }
                className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
              />
            </div>
          </div>

          <div className="grid md:grid-cols-3 gap-6">
            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                State
              </Label>
              <Input
                type="text"
                placeholder="Enter"
                value={formData.state}
                onChange={(e) =>
                  setFormData((prev) => ({ ...prev, state: e.target.value }))
                }
                className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
              />
            </div>
            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                Zipcode
              </Label>
              <Input
                type="text"
                placeholder="Enter"
                value={formData.zipcode}
                onChange={(e) =>
                  setFormData((prev) => ({ ...prev, zipcode: e.target.value }))
                }
                className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
              />
            </div>
            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                Age Range
              </Label>
              <Select
                value={formData.ageRange}
                onValueChange={(value) =>
                  setFormData((prev) => ({ ...prev, ageRange: value }))
                }
              >
                <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                  <SelectValue placeholder="Select" />
                </SelectTrigger>
                <SelectContent className="bg-playli-primary-dark border-gray-600">
                  {ageRanges.map((range) => (
                    <SelectItem
                      key={range}
                      value={range}
                      className="text-white"
                    >
                      {range}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>
          </div>

          <div className="grid md:grid-cols-3 gap-6">
            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                Event Start Date
              </Label>
              <div className="relative">
                <Input
                  type="date"
                  value={formData.startDate}
                  onChange={(e) =>
                    setFormData((prev) => ({
                      ...prev,
                      startDate: e.target.value,
                    }))
                  }
                  className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none"
                />
                <Calendar className="absolute right-4 top-1/2 transform -translate-y-1/2 text-playli-secondary h-4 w-4 pointer-events-none" />
              </div>
            </div>
            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                Event End Date
              </Label>
              <div className="relative">
                <Input
                  type="date"
                  value={formData.endDate}
                  onChange={(e) =>
                    setFormData((prev) => ({
                      ...prev,
                      endDate: e.target.value,
                    }))
                  }
                  className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none"
                />
                <Calendar className="absolute right-4 top-1/2 transform -translate-y-1/2 text-playli-secondary h-4 w-4 pointer-events-none" />
              </div>
            </div>
            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                Event Time
              </Label>
              <Input
                type="time"
                value={formData.eventTime}
                onChange={(e) =>
                  setFormData((prev) => ({
                    ...prev,
                    eventTime: e.target.value,
                  }))
                }
                className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none"
              />
            </div>
          </div>

          <div className="grid md:grid-cols-3 gap-6">
            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                Gender
              </Label>
              <Select
                value={formData.gender}
                onValueChange={(value) =>
                  setFormData((prev) => ({ ...prev, gender: value }))
                }
              >
                <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                  <SelectValue placeholder="Select" />
                </SelectTrigger>
                <SelectContent className="bg-playli-primary-dark border-gray-600">
                  {genders.map((gender) => (
                    <SelectItem
                      key={gender}
                      value={gender}
                      className="text-white"
                    >
                      {gender}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>
            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                Event Type
              </Label>
              <Select
                value={formData.eventType}
                onValueChange={(value) =>
                  setFormData((prev) => ({ ...prev, eventType: value }))
                }
              >
                <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                  <SelectValue placeholder="Select" />
                </SelectTrigger>
                <SelectContent className="bg-playli-primary-dark border-gray-600">
                  {eventTypes.map((type) => (
                    <SelectItem key={type} value={type} className="text-white">
                      {type}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>
            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                Select Team
              </Label>
              <Select
                value={formData.team}
                onValueChange={(value) =>
                  setFormData((prev) => ({ ...prev, team: value }))
                }
              >
                <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                  <SelectValue placeholder="Select" />
                </SelectTrigger>
                <SelectContent className="bg-playli-primary-dark border-gray-600">
                  {teams.map((team) => (
                    <SelectItem key={team} value={team} className="text-white">
                      {team}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>
          </div>

          <div>
            <Label className="block text-sm font-medium text-white mb-2 font-poppins">
              Description
            </Label>
            <Textarea
              placeholder="Enter"
              rows={4}
              value={formData.description}
              onChange={(e) =>
                setFormData((prev) => ({
                  ...prev,
                  description: e.target.value,
                }))
              }
              className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none resize-none placeholder:text-playli-secondary"
            />
          </div>

          <div className="flex justify-end">
            <Button
              type="submit"
              className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary font-medium px-8 py-3 rounded-lg transition-colors"
            >
              Add
            </Button>
          </div>
        </form>
      </DialogContent>
    </Dialog>
  );
}
