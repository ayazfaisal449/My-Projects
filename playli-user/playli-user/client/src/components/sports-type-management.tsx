import { useState } from "react";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog";
import { Badge } from "@/components/ui/badge";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import { Eye, Trash2, X } from "lucide-react";

export function SportsTypeManagement() {
  const [isAddDialogOpen, setIsAddDialogOpen] = useState(false);
  const [newSportsType, setNewSportsType] = useState({
    id: "",
    name: "",
  });

  const [sportsTypes] = useState([
    { id: "001", name: "Football" },
    { id: "002", name: "Basketball" },
    { id: "003", name: "Standard" },
    { id: "004", name: "Tennis" },
    { id: "005", name: "Cricket" },
    { id: "006", name: "Hockey" },
    { id: "007", name: "Volleyball" },
    { id: "008", name: "Cricket" },
    { id: "009", name: "Badminton" },
    { id: "010", name: "Football" },
    { id: "011", name: "Basketball" },
    { id: "012", name: "Basketball" },
  ]);

  const handleAddSportsType = () => {
    console.log("Adding sports type:", newSportsType);
    setIsAddDialogOpen(false);
    setNewSportsType({ id: "", name: "" });
  };

  const generateNextId = () => {
    const maxId = Math.max(...sportsTypes.map((s) => parseInt(s.id)));
    return `S - ${String(maxId + 1).padStart(3, "0")}`;
  };

  return (
    <Card className="bg-playli-primary-dark border-gray-700">
      <CardHeader className="flex flex-row items-center justify-between">
        <CardTitle className="text-xl font-semibold text-white font-poppins">
          Sports Type
        </CardTitle>
        <Dialog open={isAddDialogOpen} onOpenChange={setIsAddDialogOpen}>
          <DialogTrigger asChild>
            <Button
              className="bg-playli-accent hover:bg-playli-accent/80 text-white font-semibold"
              onClick={() =>
                setNewSportsType({ id: generateNextId(), name: "" })
              }
            >
              Add Sport Type
            </Button>
          </DialogTrigger>
          <DialogContent className="bg-playli-primary-dark border-gray-700 text-white max-w-2xl">
            <DialogHeader>
              <DialogTitle className="text-white font-poppins">
                Add Sports Type
              </DialogTitle>
            </DialogHeader>
            <div className="space-y-4">
              <div>
                <Label
                  htmlFor="sportId"
                  className="text-sm font-medium text-playli-secondary"
                >
                  Sport ID Number
                </Label>
                <p className="text-white font-poppins text-lg mt-1">
                  {newSportsType.id}
                </p>
              </div>
              <div>
                <Label
                  htmlFor="sportType"
                  className="text-sm font-medium text-playli-secondary"
                >
                  Sport Type
                </Label>
                <Input
                  id="sportType"
                  value={newSportsType.name}
                  onChange={(e) =>
                    setNewSportsType({ ...newSportsType, name: e.target.value })
                  }
                  className="bg-playli-primary-dark mb-10 border-gray-600 text-white placeholder-gray-400"
                  placeholder="Enter"
                />
              </div>
              <Button
                onClick={handleAddSportsType}
                className="w-full bg-playli-accent hover:bg-playli-accent/80 text-playli-primary font-semibold"
              >
                Add
              </Button>
            </div>
          </DialogContent>
        </Dialog>
      </CardHeader>
      <CardContent>
        <div className="bg-playli-primary-dark rounded-lg overflow-hidden">
          <Table>
            <TableHeader style={{ backgroundColor: "#16db6521" }}>
              <TableRow className="border-gray-700">
                <TableHead
                  style={{ width: "33.33%" }}
                  className="text-playli-secondary font-poppins"
                >
                  Sport ID
                </TableHead>
                <TableHead
                  style={{ width: "33.33%" }}
                  className="text-playli-secondary font-poppins"
                >
                  Sports Type
                </TableHead>
                <TableHead
                  style={{ width: "33.33%" }}
                  className="text-playli-secondary font-poppins text-right"
                >
                  Action
                </TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {sportsTypes.map((sport) => (
                <TableRow key={sport.id} className="border-gray-700">
                  <TableCell
                    style={{ width: "50.33%" }}
                    className="text-white font-poppins"
                  >
                    {sport.id}
                  </TableCell>
                  <TableCell
                    style={{ width: "50.33%" }}
                    className="text-white font-poppins"
                  >
                    {sport.name}
                  </TableCell>
                  <TableCell style={{ width: "50.33%" }} className="text-right">
                    <div className="flex items-center justify-end space-x-2">
                      <Button
                        variant="ghost"
                        size="sm"
                        className="p-2 hover:bg-gray-700"
                      >
                        <Eye className="h-4 w-4 text-primary" />
                      </Button>
                      <Button
                        variant="ghost"
                        size="sm"
                        className="p-2 hover:bg-gray-700"
                      >
                        <Trash2 className="h-4 w-4 text-red-500" />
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
  );
}
