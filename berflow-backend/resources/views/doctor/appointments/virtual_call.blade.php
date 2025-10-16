<div id="call-interface" class="{{ $type }}-call">
    <div id="remote-media"></div>
    <div id="local-media"></div>

    <script src="//sdk.twilio.com/js/video/releases/2.3.0/twilio-video.min.js"></script>
    <script>
        const token = "{{ $token }}";
        const roomName = "{{ $roomName }}";
        const callType = "{{ $type }}";

        // Initialize Twilio connection
        if (callType === 'video') {
            Twilio.Video.connect(token, {
                name: roomName
            }).then(room => {
                console.log('Connected to room:', room.name);

                room.on('participantConnected', participant => {
                    console.log('Participant connected:', participant.identity);
                });
            });
        } else {
            // Audio call implementation
        }
    </script>
</div>
