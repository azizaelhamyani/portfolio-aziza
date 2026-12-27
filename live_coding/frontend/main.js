const bodyTable=document.getElementById("bodyTable")
const api="http://localhost:8000/backend/api/Gestionmatire.php"
const nom_matiere =document.getElementById("nom_matiere")
const description=document.getElementById("description")
const sectionForm=document.getElementById("sectionForm")
const btnAjouter=document.getElementById("btnAjouter")
const btnAnnuler=document.getElementById("annulerBtn")
function afficherMatiere(){
    fetch(api).then(response=>{
        if(!response.ok) throw new Error(`HTTP ${response.status}`)
        return response.json()
    })
    .then(data=>{
        if(!Array.isArray(data)) throw new Error("Réponse API invalide")
        bodyTable.replaceChildren()
        data.forEach(element => {
            const row=document.createElement("tr")
            ;[element.id_matiere,element.nom_matiere,element.description].forEach(value=>{
                const cell=document.createElement("td")
                cell.textContent=value ?? ""
                row.appendChild(cell)
            })
            bodyTable.appendChild(row)
        });
    }).catch(error=>console.error(error))
}



function ajouterMatiere(){
    fetch(api,{
        method:"POST",
        headers:{'Content-Type': 'application/json'},
        body:JSON.stringify({
            nom_matiere:nom_matiere.value,
            description:description.value
        })
    }).then(response=>{
        if(!response.ok) throw new Error(`HTTP ${response.status}`)
        return response.json()
    })
    .then(data=>{
        console.log(data)
        document.getElementById("form").reset()
        afficherMatiere()
    }
    ).catch(error=>console.error(error))
}

document.getElementById("form").addEventListener("submit",event=>{
    event.preventDefault()
    ajouterMatiere()
})

document.addEventListener("DOMContentLoaded",()=>afficherMatiere())

btnAjouter.addEventListener("click",()=>{
    sectionForm.classList.remove("hidden")
})

btnAnnuler.addEventListener("click",()=>{
    sectionForm.classList.add("hidden")
})