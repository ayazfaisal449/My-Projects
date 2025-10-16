import { useState } from "react";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { Checkbox } from "@/components/ui/checkbox";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { ArrowLeft, Calendar, X, Check, ChevronDown } from "lucide-react";

interface EventFormProps {
  isOpen: boolean;
  onClose: () => void;
  onCreateEvent: (eventData: any) => void;
  onBoostRequest?: () => void;
}

export function EventForm({ isOpen, onClose, onCreateEvent, onBoostRequest }: EventFormProps) {
  const [showSportsDropdown, setShowSportsDropdown] = useState(false);
  const [hoveredTeam, setHoveredTeam] = useState<string | null>(null);
  
  // Close dropdown when clicking outside
  const handleClickOutside = () => {
    setShowSportsDropdown(false);
  };
  const [formData, setFormData] = useState({
    eventName: '',
    sportsTypes: [] as string[],
    requiredUsers: '',
    location: '',
    city: '',
    country: '',
    state: '',
    zipcode: '',
    ageRange: '',
    startDate: '',
    endDate: '',
    eventTime: '',
    gender: '',
    eventType: '',
    team: '',
    description: ''
  });

  const sportsOptions = [
    'Basketball',
    'Football',
    'Tennis',
    'Volleyball',
    'Cricket'
  ];

  const ageRanges = ['18 - 20', '21 - 23', '24 - 26'];
  const genders = ['Male', 'Female'];
  const eventTypes = ['Public', 'Private'];
  const teams = ['Thunder Strikers', 'Alex Hopers'];

  const handleSportsTypeChange = (sport: string, checked: boolean) => {
    if (checked) {
      setFormData(prev => ({
        ...prev,
        sportsTypes: [...prev.sportsTypes, sport]
      }));
    } else {
      setFormData(prev => ({
        ...prev,
        sportsTypes: prev.sportsTypes.filter(s => s !== sport)
      }));
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    // First trigger boost request dialog
    if (onBoostRequest) {
      onBoostRequest();
    }
    // Reset form
    setFormData({
      eventName: '',
      sportsTypes: [],
      requiredUsers: '',
      location: '',
      city: '',
      country: '',
      state: '',
      zipcode: '',
      ageRange: '',
      startDate: '',
      endDate: '',
      eventTime: '',
      gender: '',
      eventType: '',
      team: '',
      description: ''
    });
  };

  if (!isOpen) return null;

  return (
    <div className="w-full">
      <Card className="bg-playli-primary-dark border-gray-700 text-white">
        <CardHeader className="flex flex-row items-center justify-between ">
          <div className="flex items-center space-x-2">
            <Button
              variant="ghost"
              size="sm"
              onClick={onClose}
              className="text-playli-secondary hover:text-white"
            >
              <ArrowLeft className="h-5 w-5" />
            </Button>
            <CardTitle className="text-sm font-semibold text-white font-poppins">
              Create Event
            </CardTitle>
          </div>
          <Button
            variant="ghost"
            size="sm"
            className="text-playli-secondary hover:text-white"
            onClick={onClose}
          >
            <X className="h-4 w-4" />
          </Button>
        </CardHeader>

        <CardContent>
          <form onSubmit={handleSubmit} className="space-y-2">
            <div className="grid md:grid-cols-3 gap-6">
              <div>
                <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                  Event Name
                </Label>
                <Input
                  type="text"
                  placeholder="Enter"
                  value={formData.eventName}
                  onChange={(e) => setFormData(prev => ({ ...prev, eventName: e.target.value }))}
                  className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
                />
              </div>
              
              <div>
                <Label className="block text-sm font-medium text-white mb-2 font-poppins">Sports Type</Label>
                <div className="relative">
                  <div 
                    className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent cursor-pointer flex items-center justify-between"
                    onClick={(e) => {
                      e.stopPropagation();
                      setShowSportsDropdown(!showSportsDropdown);
                    }}
                  >
                    <span className={formData.sportsTypes.length > 0 ? 'text-white' : 'text-playli-secondary'}>
                      {formData.sportsTypes.length > 0 
                        ? formData.sportsTypes.join(', ')
                        : 'Select'
                      }
                    </span>
                    <ChevronDown className={`h-4 w-4 transition-transform ${showSportsDropdown ? 'rotate-180' : ''}`} />
                  </div>
                  
                  {showSportsDropdown && (
                    <div className="absolute z-50 w-full mt-1 bg-playli-primary-dark border border-gray-600 rounded-lg shadow-lg max-h-48 overflow-y-auto">
                      {sportsOptions.map((sport) => (
                        <div
                          key={sport}
                          className="flex items-center space-x-3 px-4 py-3 hover:bg-gray-700 cursor-pointer border-b border-gray-600 last:border-b-0"
                          onClick={(e) => {
                            e.stopPropagation();
                            // handleSportsTypeChange(sport, !formData.sportsTypes.includes(sport));
                          }}
                        >
                          <Checkbox
                            checked={formData.sportsTypes.includes(sport)}
                            onChange={() => {}}
                            className="border-gray-500 data-[state=checked]:bg-playli-accent data-[state=checked]:border-playli-accent"
                          />
                          <span className="text-white text-sm font-medium">{sport}</span>
                          {formData.sportsTypes.includes(sport) && (
                            <Check className="h-4 w-4 text-playli-accent ml-auto" />
                          )}
                        </div>
                      ))}
                    </div>
                  )}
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
                  onChange={(e) => setFormData(prev => ({ ...prev, requiredUsers: e.target.value }))}
                  className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
                />
              </div>
            </div>

            <div className="grid md:grid-cols-3 gap-6">
              <div>
                <Label className="block text-sm font-medium text-white mb-2 font-poppins">Location</Label>
                <Input
                  type="text"
                  placeholder="Enter"
                  value={formData.location}
                  onChange={(e) => setFormData(prev => ({ ...prev, location: e.target.value }))}
                  className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
                />
              </div>
              <div>
                <Label className="block text-sm font-medium text-white mb-2 font-poppins">City</Label>
                <Input
                  type="text"
                  placeholder="Enter"
                  value={formData.city}
                  onChange={(e) => setFormData(prev => ({ ...prev, city: e.target.value }))}
                  className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
                />
              </div>
              <div>
                <Label className="block text-sm font-medium text-white mb-2 font-poppins">Country</Label>
                <Input
                  type="text"
                  placeholder="Enter"
                  value={formData.country}
                  onChange={(e) => setFormData(prev => ({ ...prev, country: e.target.value }))}
                  className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
                />
              </div>
            </div>

            <div className="grid md:grid-cols-3 gap-6">
              <div>
                <Label className="block text-sm font-medium text-white mb-2 font-poppins">State</Label>
                <Input
                  type="text"
                  placeholder="Enter"
                  value={formData.state}
                  onChange={(e) => setFormData(prev => ({ ...prev, state: e.target.value }))}
                  className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
                />
              </div>
              <div>
                <Label className="block text-sm font-medium text-white mb-2 font-poppins">Zipcode</Label>
                <Input
                  type="text"
                  placeholder="Enter"
                  value={formData.zipcode}
                  onChange={(e) => setFormData(prev => ({ ...prev, zipcode: e.target.value }))}
                  className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
                />
              </div>
              <div>
                <Label className="block text-sm font-medium text-white mb-2 font-poppins">Age Range</Label>
                <Select value={formData.ageRange} onValueChange={(value) => setFormData(prev => ({ ...prev, ageRange: value }))}>
                  <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                    <SelectValue placeholder="Select" />
                  </SelectTrigger>
                  <SelectContent className="bg-playli-primary-dark border-gray-600">
                    {ageRanges.map((range) => (
                      <SelectItem key={range} value={range} className="text-white">
                        {range}
                      </SelectItem>
                    ))}
                  </SelectContent>
                </Select>
              </div>
            </div>

            <div className="grid md:grid-cols-3 gap-3">
              <div>
                <Label className="block text-sm font-medium text-white mb-2 font-poppins">Event Start Date</Label>
                <div className="relative">
                  <Input
                    type="date"
                    value={formData.startDate}
                    onChange={(e) => setFormData(prev => ({ ...prev, startDate: e.target.value }))}
                    className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none"
                  />
                  {/* <Calendar className="absolute right-4 top-1/2 transform -translate-y-1/2 text-playli-secondary h-4 w-4 pointer-events-none" /> */}
                </div>
              </div>
              <div>
                <Label className="block text-sm font-medium text-white mb-2 font-poppins">Event End Date</Label>
                <div className="relative">
                  <Input
                    type="date"
                    value={formData.endDate}
                    onChange={(e) => setFormData(prev => ({ ...prev, endDate: e.target.value }))}
                    className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none"
                  />
                  <Calendar className="absolute right-4 top-1/2 transform -translate-y-1/2 text-playli-secondary h-4 w-4 pointer-events-none" />
                </div>
              </div>
              <div>
                <Label className="block text-sm font-medium text-white mb-2 font-poppins">Event Time</Label>
                <Input
                  type="time"
                  value={formData.eventTime}
                  onChange={(e) => setFormData(prev => ({ ...prev, eventTime: e.target.value }))}
                  className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none"
                />
              </div>
            </div>

            <div className="grid md:grid-cols-3 gap-6">
              <div>
                <Label className="block text-sm font-medium text-white mb-2 font-poppins">Gender</Label>
                <Select value={formData.gender} onValueChange={(value) => setFormData(prev => ({ ...prev, gender: value }))}>
                  <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                    <SelectValue placeholder="Select" />
                  </SelectTrigger>
                  <SelectContent className="bg-playli-primary-dark border-gray-600">
                    {genders.map((gender) => (
                      <SelectItem key={gender} value={gender} className="text-white">
                        {gender}
                      </SelectItem>
                    ))}
                  </SelectContent>
                </Select>
              </div>
              <div>
                <Label className="block text-sm font-medium text-white mb-2 font-poppins">Event Type</Label>
                <Select value={formData.eventType} onValueChange={(value) => setFormData(prev => ({ ...prev, eventType: value }))}>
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
              
              {/* Conditional Team Selection - Only show when Event Type is "Public" */}
              {formData.eventType === 'Private' && (
                <div>
                  <Label className="block text-sm font-medium text-white mb-2 font-poppins">Select Team</Label>
                  <div className="space-y-3">
                    {/* Main Team Dropdown with Hover Sub-dropdown */}
                    <div className="relative">
                      <Select value={formData.team} onValueChange={(value) => setFormData(prev => ({ ...prev, team: value }))}>
                        <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                          <SelectValue placeholder="Select" />
                        </SelectTrigger>
                        <SelectContent className="bg-playli-primary-dark border-gray-600">
                          {teams.map((team) => (
                            <SelectItem 
                              key={team} 
                              value={team} 
                              className="text-white relative"
                              onMouseEnter={() => setHoveredTeam(team)}
                              onMouseLeave={() => setHoveredTeam(null)}
                            >
                              {team}
                              {hoveredTeam === team && (
                                <div className="absolute left-full top-0 ml-1 bg-playli-primary-dark border border-gray-600 rounded-lg p-2 shadow-lg z-50 min-w-[200px]" style={{
                                  marginInline:'-207px',marginBlock:'40px'
                                }}>
                                  <div className="space-y-1">
                                    {['Alex Hopers', 'John Smith', 'Mike Johnson', 'Sarah Davis'].map((member) => (
                                      <div key={member} className="flex items-center space-x-2 text-xs">
                                        <Checkbox 
                                          id={`${team}-${member}`}
                                          className="h-3 w-3 border-gray-500 data-[state=checked]:bg-playli-accent data-[state=checked]:border-playli-accent"
                                        />
                                        <Label 
                                          htmlFor={`${team}-${member}`} 
                                          className="text-white cursor-pointer text-xs"
                                        >
                                          {member}
                                        </Label>
                                      </div>
                                    ))}
                                  </div>
                                </div>
                              )}
                            </SelectItem>
                          ))}
                        </SelectContent>
                      </Select>
                    </div>
                    
                    {/* Sub-dropdown with checkboxes when team is selected */}
                    {/* {formData.team && (
                      <div className="bg-playli-primary-dark border border-gray-600 rounded-lg p-4">
                        <Label className="block text-sm font-medium text-white mb-3 font-poppins">
                          Team Members ({formData.team})
                        </Label>
                        <div className="space-y-2">
                          {['Alex Hopers', 'John Smith', 'Mike Johnson', 'Sarah Davis'].map((member) => (
                            <div key={member} className="flex items-center space-x-2">
                              <Checkbox 
                                id={member}
                                className="border-gray-500 data-[state=checked]:bg-playli-accent data-[state=checked]:border-playli-accent"
                              />
                              <Label 
                                htmlFor={member} 
                                className="text-sm text-white cursor-pointer font-poppins"
                              >
                                {member}
                              </Label>
                            </div>
                          ))}
                        </div>
                      </div>
                    )} */}
                  </div>
                </div>
              )}
            </div>

            <div>
              <Label className="block text-sm font-medium text-white mb-2 font-poppins">Description</Label>
              <Textarea
                placeholder="Enter"
                rows={4}
                value={formData.description}
                onChange={(e) => setFormData(prev => ({ ...prev, description: e.target.value }))}
                className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none resize-none placeholder:text-playli-secondary"
              />
            </div>

            <div className="flex justify-end space-x-4">
              <Button
                type="button"
                variant="outline"
                onClick={onClose}
                className="border-gray-600 text-playli-secondary hover:text-white hover:bg-gray-700"
              >
                Cancel
              </Button>
              <Button
                type="submit"
                className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary font-medium px-8 py-3 rounded-lg transition-colors"
              >
                Add
              </Button>
            </div>
          </form>
        </CardContent>
      </Card>
    </div>
  );
}