let image = document.getElementById('mainsliderimages');
let images = ['images/main1.jpg', 'images/main2.jpg', 'images/main3.jpg']
let sequenceimg = 0;
setInterval(function () {
    sequenceimg === images.length - 1 ? (sequenceimg = 0) : sequenceimg++;
    image.src = images[sequenceimg];
}, 2800);

