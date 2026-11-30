// Content body
const Body = document.body

// Sidebar stuff
const Sidebar = Body.querySelector(".Sidebar")
const Buttons = Sidebar.getElementsByClassName("DashboardButton")

// Server Selection Stuff
var CurrentSelectedServer = Sidebar.querySelector(".ServerDropdown-Current")
const ServerList = Sidebar.getElementsByClassName("ServerChangeButton")

// IFrame stuff
const IFrame = document.getElementsByClassName("PageContent-IFrame")[0]

for (const Button of Buttons) {
    Button.addEventListener("click", () => {
        IFrame.contentWindow.location.replace(`./dashboardsubpages/${Button.id}.php`)
        Body.querySelector(".DashboardButton-Active").className = "DashboardButton"
        Button.className = "DashboardButton-Active"
    })
}

for (const ServerButton of ServerList) {
    ServerButton.addEventListener("click", () => {
        // The data to be sent
        const Data = {
            "ServerIndex": ServerButton.id
        }

        // Sends data back to the server
        fetch("../../scripts/ServerSwapper.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json" 
            },
            body: JSON.stringify(Data)
        }).then(response => response.json())
        // If Success
        .then(result => {
            window.location.reload()
        })
        // If Error
        .catch(error => {
            return
        })


    })
}