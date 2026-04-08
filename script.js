const apiKey = "8cba0f48184d10dd4145ae8c3a1b5c56"; // replace with your OpenWeather API key

function getWeather() {
    const city = document.getElementById("city").value;
    if (city === "") return alert("Please enter city name");

    const weatherURL = 
    `https://api.openweathermap.org/data/2.5/weather?q=${city}&units=metric&appid=${apiKey}`;

    const forecastURL = 
    `https://api.openweathermap.org/data/2.5/forecast?q=${city}&units=metric&appid=${apiKey}`;

    // Current Weather
    fetch(weatherURL)
        .then(res => res.json())
        .then(data => {
            document.getElementById("weather").innerHTML = `
                <h3>${data.name}</h3>
                <p>🌡 Temp: ${data.main.temp} °C</p>
                <p>☁ Weather: ${data.weather[0].description}</p>
                <p>💧 Humidity: ${data.main.humidity}%</p>
                <p>💨 Wind: ${data.wind.speed} m/s</p>
            `;
        });

    // 5-Day Forecast
    fetch(forecastURL)
        .then(res => res.json())
        .then(data => {
            let forecastHTML = "<h3>5-Day Forecast</h3>";
            for (let i = 0; i < data.list.length; i += 8) {
                forecastHTML += `
                    <div class="forecast-item">
                        <p>${data.list[i].dt_txt.split(" ")[0]}</p>
                        <p>🌡 ${data.list[i].main.temp} °C</p>
                        <p>${data.list[i].weather[0].description}</p>
                    </div>
                `;
            }
            document.getElementById("forecast").innerHTML = forecastHTML;
        });
}
