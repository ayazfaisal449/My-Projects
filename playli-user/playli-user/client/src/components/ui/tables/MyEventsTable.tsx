// ./tables/AllEventsTable.tsx
import React from 'react';
import DataTable from '../DataTable';

const AllEventsTable = ({
  events,
  onDelete,
  onView,
  onCancel,
  onChat,
  onBoost,
}: {
  events: any[];
  onDelete: (id: string) => void;
  onView: (id: string) => void;
  onCancel: (id: string) => void;
  onChat: (id: string) => void;
  onBoost: (id: string) => void;
}) => {
  return (
    <DataTable
      events={events}
      showOrganizer={true}
      onDeleteEvent={onDelete}
      onViewEvent={onView}
      onCancelEvent={onCancel}
      onChatEvent={onChat}
      onBoostEvent={onBoost}
      currentTab="all-events"
    />
  );
};

export default AllEventsTable;
