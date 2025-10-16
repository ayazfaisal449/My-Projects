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

export function RoleManagement() {
  const [isAddDialogOpen, setIsAddDialogOpen] = useState(false);
  const [newRole, setNewRole] = useState({
    id: "",
    name: "",
  });

  const [roles] = useState([
    { id: "001", name: "Admin" },
    { id: "002", name: "Team Lead" },
    { id: "003", name: "Team Lead" },
    { id: "004", name: "Team Lead" },
    { id: "005", name: "Admin" },
    { id: "006", name: "Team Lead" },
    { id: "007", name: "Team Lead" },
    { id: "008", name: "Admin" },
    { id: "009", name: "Team Lead" },
    { id: "010", name: "Team Lead" },
    { id: "011", name: "Admin" },
    { id: "012", name: "Team Lead" },
  ]);

  const handleAddRole = () => {
    console.log("Adding role:", newRole);
    setIsAddDialogOpen(false);
    setNewRole({ id: "", name: "" });
  };

  const generateNextId = () => {
    const maxId = Math.max(...roles.map((r) => parseInt(r.id)));
    return `R - ${String(maxId + 1).padStart(3, "0")}`;
  };

  return (
    <Card className="bg-playli-primary-dark border-gray-700">
      <CardHeader className="flex flex-row items-center justify-between">
        <CardTitle className="text-xl font-semibold text-white font-poppins">
          Role
        </CardTitle>
        <Dialog open={isAddDialogOpen} onOpenChange={setIsAddDialogOpen}>
          <DialogTrigger asChild>
            <Button
              className="bg-playli-accent hover:bg-playli-accent/80 text-white font-semibold"
              onClick={() => setNewRole({ id: generateNextId(), name: "" })}
            >
              Add Role
            </Button>
          </DialogTrigger>
          <DialogContent className="bg-playli-primary-dark border-gray-700 text-white max-w-2xl">
            <DialogHeader>
              <DialogTitle className="text-white font-poppins">
                Add Role
              </DialogTitle>
            </DialogHeader>
            <div className="space-y-4">
              <div>
                <Label
                  htmlFor="roleId"
                  className="text-sm font-medium text-playli-secondary"
                >
                  Role ID Number
                </Label>
                <p className="text-white font-poppins text-lg mt-1">
                  {newRole.id}
                </p>
              </div>
              <div>
                <Label
                  htmlFor="roleName"
                  className="text-sm font-medium text-playli-secondary"
                >
                  Role
                </Label>
                <Input
                  id="roleName"
                  value={newRole.name}
                  onChange={(e) =>
                    setNewRole({ ...newRole, name: e.target.value })
                  }
                  className="bg-playli-primary-dark mb-10 border-gray-600 text-white placeholder-gray-400"
                  placeholder="Enter"
                />
              </div>
              <div className="flex  items-center justify-center">
                <Button
                  onClick={handleAddRole}
                  className="w-80  bg-playli-accent hover:bg-playli-accent/80 text-white font-semibold"
                >
                  Add
                </Button>
              </div>
            </div>
          </DialogContent>
        </Dialog>
      </CardHeader>
      <CardContent>
        <div className="bg-playli-primary-dark rounded-lg overflow-hidden">
          <Table>
            <TableHeader style={{ backgroundColor: "#16db6521" }}>
              <TableRow className="border-gray-700">
                <TableHead style={{ width: "50.33%" }}  className="text-playli-secondary font-poppins">
                  Role ID
                </TableHead>
                <TableHead style={{ width: "50.33%" }}  className="text-playli-secondary font-poppins">
                  Role
                </TableHead>
                <TableHead style={{ width: "50.33%" }}  className="text-playli-secondary font-poppins text-right">
                  Action
                </TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {roles.map((role) => (
                <TableRow key={role.id} className="border-gray-700">
                  <TableCell  style={{ width: "50.33%" }}  className="text-white font-poppins">
                    {role.id}
                  </TableCell>
                  <TableCell  style={{ width: "50.33%" }}  className="text-white font-poppins">
                    {role.name}
                  </TableCell>
                  <TableCell style={{ width: "50.33%" }}  className="text-right">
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
