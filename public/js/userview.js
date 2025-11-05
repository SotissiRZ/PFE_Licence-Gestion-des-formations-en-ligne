import Plyr from 'plyr';
import 'plyr/dist/plyr.css';

 document.addEventListener('contextmenu', event => event.preventDefault());

 document.addEventListener('DOMContentLoaded', () => {
    const player = new Plyr('#player', {
        controls: ['play', 'progress', 'current-time', 'mute', 'volume', 'pip', 'airplay', 'fullscreen'],
    });
    });