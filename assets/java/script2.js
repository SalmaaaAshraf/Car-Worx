// Car Brands and Models Data
        const carData = {
          "Toyota": ["Corolla", "Camry", "RAV4", "Highlander", "Hilux", "Land Cruiser"],
  "Honda": ["Civic", "Accord", "CR-V", "Pilot"],
  "Nissan": [ "Sentra", "Sunny","Rogue", "Pathfinder","Altima",],
  "Hyundai": ["Elantra", "Sonata", "Tucson", "Santa Fe"],
  "Kia": [ "Cerato","Sportage", "Soul","Sorento", "Telluride"],
  "Ford": ["Fiesta", "Focus", "Mustang", "Explorer", "Ranger", "Raptor"],
  "Chevrolet": ["Spark", "Malibu", "Equinox", "Tahoe"],
  "Volkswagen": ["Jetta", "Passat", "Tiguan", "Atlas"],
  "Mazda": ["Mazda3", "Mazda6", "CX-5", "CX-9"],
  "Subaru": ["Impreza", "Legacy", "Outback", "Forester"],
  "Mercedes-Benz": ["A-Class", "C-Class", "E-Class", "S-Class","G-Class"],
  "BMW": ["3 Series", "5 Series", "X3", "X5"],
  "Audi": ["A3", "A4", "Q5", "Q7"],
  "Lexus": ["IS", "ES", "RX", "GX"],
  "Jaguar": ["XE", "XF", "F-PACE", "I-PACE"],
  "Volvo": ["S60", "XC40", "XC60", "XC90"],
  "Cadillac": ["ATS", "CTS", "Escalade", "XT5"],
  "Genesis": ["G70", "G80", "GV80"],
  "Porsche": ["911", "Cayenne", "Macan", "Panamera"],
  "Acura": ["ILX", "TLX", "RDX", "MDX"],
  "Ferrari": ["488", "Roma", "F8", "SF90"],
  "Lamborghini": ["Huracan", "Aventador", "Urus"],
  "McLaren": ["570S", "720S", "Artura"],
  "Aston Martin": ["Vantage", "DB11", "DBX"],
  "Bugatti": ["Chiron", "Divo"],
  "Koenigsegg": ["Jesko", "Regera"],
  "Pagani": ["Huayra", "Zonda"],
  "Tesla": ["Model S", "Model 3", "Model X", "Model Y"],
  "Rivian": ["R1T", "R1S"],
  "Lucid": ["Air", "Gravity"],
  "Polestar": ["Polestar 2", "Polestar 3"],
  "BYD": ["Han", "Tang"],
  "NIO": ["ES6", "ET7"],
  "Jeep": ["Wrangler", "Cherokee", "Grand Cherokee"],
  "Land Rover": ["Defender", "Discovery", "Range Rover"],
  "GMC": ["Sierra", "Yukon"],
  "Ram": ["1500", "2500", "3500"]
        };

        // Populate Car Brands
        const brandDropdown = document.getElementById("car-brand");
        Object.keys(carData).forEach(brand => {
            let option = document.createElement("option");
            option.value = brand;
            option.textContent = brand;
            brandDropdown.appendChild(option);
        });