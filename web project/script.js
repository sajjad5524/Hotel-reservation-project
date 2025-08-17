const hotels=[
  {
    name:"Pan Pacific Sonargaon Dhaka",
    image:"https://images.trvl-media.com/lodging/1000000/10000/500/476/a13850cb.jpg?impolicy=fcrop&w=1200&h=800&quality=medium",
    price:"৳ 15,000/night",
    description:"Luxurious hotel in Dhaka with premium amenities.",
    link:"https://www.panpacific.com/en/hotels-and-resorts/pp-dhaka/rooms.html"
  },
  {
    name:"The Peninsula Chittagong",
    image:"https://www.peninsulactg.com/wp-content/uploads/2024/09/standerd-delux.webp",
    price:"৳ 12,500/night",
    description:"Modern rooms in the heart of Chittagong city with rooftop dining.",
    link:"https://www.peninsulactg.com/suite/standard-delux/"
  },
  {
    name:"Best western Heritage Hotel",
    image:"https://bwheritagehotel.com/wp-content/uploads/2022/05/Premium-sea-view-bed.jpg",
    price:"৳ 10,000/night",
    description:"Beachfront hotel with stunning views and an infinity pool.",
    link:"https://bwheritagehotel.com/executive-suit/"
  },
  {
    name:"InterContinental Dhaka",
    image:"https://digital.ihg.com/is/image/ihg/intercontinental-dhaka-8213137108-3x2",
    price:"৳ 18,000/night",
    description:"Iconic luxury hotel in Dhaka",
    link:"https://www.ihg.com/intercontinental/hotels/us/en/dhaka/dachb/hoteldetail/rooms"
  }
];
const roomsList=document.getElementById("rooms-list");
hotels.forEach(hotel=>{
  const card=document.createElement("div");
  card.classList.add("room__card");
  card.innerHTML=`
    <img src="${hotel.image}" alt="${hotel.name}" style="max-width:300px;max-height:180px;object-fit:cover;">
    <div class="room__card__details">
      <div>
        <h4>${hotel.name}</h4>
        <p>${hotel.description}</p>
      </div>
      <div>
        <h3>${hotel.price}</h3>
        <button class="btn">Book Now</button>
      </div>
    </div>
  `;
  card.querySelector("button").addEventListener("click",()=>window.open(hotel.link,"_blank"));
  roomsList.appendChild(card);
});
