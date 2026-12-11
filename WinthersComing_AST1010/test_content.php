<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script>

<style>
th, td {
  padding: 10px;
}

.cbox { filter: hue-rotate(170deg) }
.rbox { filter: hue-rotate(170deg) }

#question {
  border: 1px solid;
  padding: 10px;
  box-shadow: 5px 5px #888888;
}

button {
  background-color: #DD4B39; /*#0095ff;*/
  border: 1px solid transparent;
  border-radius: 3px;
  box-shadow: rgba(255, 255, 255, .4) 0 1px 0 0 inset;
  box-sizing: border-box;
  color: #fff;
  cursor: pointer;
  display: inline-block;
  font-family: -apple-system,system-ui,"Segoe UI","Liberation Sans",sans-serif;
  font-size: 13px;
  font-weight: 400;
  line-height: 1.15385;
  margin: 0;
  outline: none;
  padding: 8px .8em;
  position: relative;
  text-align: center;
  text-decoration: none;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
  vertical-align: baseline;
  white-space: nowrap;
}

button:hover,
.utton:focus {
  background-color: #C53727; /*#07c;*/
}

button:focus {
  box-shadow: 0 0 0 4px rgba(0, 149, 255, .15);
}

button:active {
  background-color: #AD2719; /*#0064bd;*/
  box-shadow: none;
}
</style>

<!-- The general layout of a question -->
<p align="center">
<div id="question" style="max-width: 500px; background-color:  #fcead8 ; margin:0 auto;">
</div>
</p>

<script type="text/javascript" src="database.json"></script>

<script type="text/javascript">

// Hashing function
var MD5 = function(d){
  var r = M(V(Y(X(d),8*d.length)));
  return r.toLowerCase()
};
function M(d){
  for(var _,m="0123456789ABCDEF",f="",r=0;r<d.length;r++)_=d.charCodeAt(r),f+=m.charAt(_>>>4&15)+m.charAt(15&_);
  return f
}
function X(d){
  for(var _=Array(d.length>>2),m=0;m<_.length;m++)_[m]=0;for(m=0;m<8*d.length;m+=8)_[m>>5]|=(255&d.charCodeAt(m/8))<<m%32;
  return _
}
function V(d){
  for(var _="",m=0;m<32*d.length;m+=8)_+=String.fromCharCode(d[m>>5]>>>m%32&255);
  return _
}
function Y(d,_){
  d[_>>5]|=128<<_%32,d[14+(_+64>>>9<<4)]=_;
  for(var m=1732584193,f=-271733879,r=-1732584194,i=271733878,n=0;n<d.length;n+=16){
    var h=m,t=f,g=r,e=i;f=md5_ii(f=md5_ii(f=md5_ii(f=md5_ii(f=md5_hh(f=md5_hh(f=md5_hh(f=md5_hh(f=md5_gg(f=md5_gg(f=md5_gg(f=md5_gg(f=md5_ff(f=md5_ff(f=md5_ff(f=md5_ff(f,r=md5_ff(r,i=md5_ff(i,m=md5_ff(m,f,r,i,d[n+0],7,-680876936),f,r,d[n+1],12,-389564586),m,f,d[n+2],17,606105819),i,m,d[n+3],22,-1044525330),r=md5_ff(r,i=md5_ff(i,m=md5_ff(m,f,r,i,d[n+4],7,-176418897),f,r,d[n+5],12,1200080426),m,f,d[n+6],17,-1473231341),i,m,d[n+7],22,-45705983),r=md5_ff(r,i=md5_ff(i,m=md5_ff(m,f,r,i,d[n+8],7,1770035416),f,r,d[n+9],12,-1958414417),m,f,d[n+10],17,-42063),i,m,d[n+11],22,-1990404162),r=md5_ff(r,i=md5_ff(i,m=md5_ff(m,f,r,i,d[n+12],7,1804603682),f,r,d[n+13],12,-40341101),m,f,d[n+14],17,-1502002290),i,m,d[n+15],22,1236535329),r=md5_gg(r,i=md5_gg(i,m=md5_gg(m,f,r,i,d[n+1],5,-165796510),f,r,d[n+6],9,-1069501632),m,f,d[n+11],14,643717713),i,m,d[n+0],20,-373897302),r=md5_gg(r,i=md5_gg(i,m=md5_gg(m,f,r,i,d[n+5],5,-701558691),f,r,d[n+10],9,38016083),m,f,d[n+15],14,-660478335),i,m,d[n+4],20,-405537848),r=md5_gg(r,i=md5_gg(i,m=md5_gg(m,f,r,i,d[n+9],5,568446438),f,r,d[n+14],9,-1019803690),m,f,d[n+3],14,-187363961),i,m,d[n+8],20,1163531501),r=md5_gg(r,i=md5_gg(i,m=md5_gg(m,f,r,i,d[n+13],5,-1444681467),f,r,d[n+2],9,-51403784),m,f,d[n+7],14,1735328473),i,m,d[n+12],20,-1926607734),r=md5_hh(r,i=md5_hh(i,m=md5_hh(m,f,r,i,d[n+5],4,-378558),f,r,d[n+8],11,-2022574463),m,f,d[n+11],16,1839030562),i,m,d[n+14],23,-35309556),r=md5_hh(r,i=md5_hh(i,m=md5_hh(m,f,r,i,d[n+1],4,-1530992060),f,r,d[n+4],11,1272893353),m,f,d[n+7],16,-155497632),i,m,d[n+10],23,-1094730640),r=md5_hh(r,i=md5_hh(i,m=md5_hh(m,f,r,i,d[n+13],4,681279174),f,r,d[n+0],11,-358537222),m,f,d[n+3],16,-722521979),i,m,d[n+6],23,76029189),r=md5_hh(r,i=md5_hh(i,m=md5_hh(m,f,r,i,d[n+9],4,-640364487),f,r,d[n+12],11,-421815835),m,f,d[n+15],16,530742520),i,m,d[n+2],23,-995338651),r=md5_ii(r,i=md5_ii(i,m=md5_ii(m,f,r,i,d[n+0],6,-198630844),f,r,d[n+7],10,1126891415),m,f,d[n+14],15,-1416354905),i,m,d[n+5],21,-57434055),r=md5_ii(r,i=md5_ii(i,m=md5_ii(m,f,r,i,d[n+12],6,1700485571),f,r,d[n+3],10,-1894986606),m,f,d[n+10],15,-1051523),i,m,d[n+1],21,-2054922799),r=md5_ii(r,i=md5_ii(i,m=md5_ii(m,f,r,i,d[n+8],6,1873313359),f,r,d[n+15],10,-30611744),m,f,d[n+6],15,-1560198380),i,m,d[n+13],21,1309151649),r=md5_ii(r,i=md5_ii(i,m=md5_ii(m,f,r,i,d[n+4],6,-145523070),f,r,d[n+11],10,-1120210379),m,f,d[n+2],15,718787259),i,m,d[n+9],21,-343485551),m=safe_add(m,h),f=safe_add(f,t),r=safe_add(r,g),i=safe_add(i,e)
  }
  return Array(m,f,r,i)
}
function md5_cmn(d,_,m,f,r,i){
  return safe_add(bit_rol(safe_add(safe_add(_,d),safe_add(f,i)),r),m)
}
function md5_ff(d,_,m,f,r,i,n){
  return md5_cmn(_&m|~_&f,d,_,r,i,n)
}
function md5_gg(d,_,m,f,r,i,n){
  return md5_cmn(_&f|m&~f,d,_,r,i,n)
}
function md5_hh(d,_,m,f,r,i,n){
  return md5_cmn(_^m^f,d,_,r,i,n)
}
function md5_ii(d,_,m,f,r,i,n){
  return md5_cmn(m^(_|~f),d,_,r,i,n)
}
function safe_add(d,_){
  var m=(65535&d)+(65535&_);
  return(d>>16)+(_>>16)+(m>>16)<<16|65535&m
}
function bit_rol(d,_){
  return d<<_|d>>>32-_
}

// Global variables we fill by loading JSON from file
var questions;
var answers;

// Data we fetch from the database
var curquestion_pointsperoption = []; // Current question points per options
var curquestion_optionstext = [];
var curquestion_options = [];
var curquestion_text = "";
var curquestion_checkonlyone = "true"; // If we only allow the student to only check one option
var curquestion_images = [];
var curquestion_images_url = [];
var curquestion_images_caption = [];
var curquestion_id = -1;

// For current quiz
var pointsperquestion;    // Array with points gotten for a given question
var maxpointsperquestion; // Array with max points for a given question
var totalquestions = 0; 
var questionnumber = 0;
var accumulatedpoints = 0; 
var accumulatedmaxpoints = 0;

// For the timer
var time = 0;
var time_seconds;
var time_minutes;
var restartClock = 0;

// Loads the data
var leaderboard;
var players;
var playerdata = [];

// Load the leaderboard data
// Escape text from outside (nicknames in results.txt) before it is put into the page as HTML
function escapeHtml(str){
  return String(str).replace(/[&<>"']/g, function(c){
    return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
  });
}

function loadResults(){
  playerdata = [];
  
  // Here we use a trick to prevent caching. If no PHP just remove everything after .txt
  fetch('https://ast1010.wintherscoming.no/results.txt?version='+<?= time() ?>)
  .then(response => response.text())
  .then((_data) => {
  leaderboard = _data;
  players = leaderboard.split(/\n/);
  for(let i = 0; i < players.length; i++){
    var pdata = players[i].split(" ");
    if(players[i].length > 0){
      playerdata.push({player: pdata[0], points: pdata[1], numquestions: pdata[2]});
    }
  }
  });
}

// Generate the leaderboard
function makeLeaderboard(){
  // Sort by points
  playerdata.sort(function(a, b) { return b.points - a.points; });

  // Idea: show scoreboard for each category

  // Sort by percentage
  //playerdata.sort(function(a, b) { return b.points/(b.numquestions+0.0001) - a.points/(a.numquestions+0.0001); });

  html  = "<p>";
  html += "<h2>Topplista</h2>";
  html += "<p align=\"center\"><img src=\"images/pokal.jpg\" width=\"50%\" style=\"border: 1px solid; box-shadow: 5px 5px #888888;\"></p>";
  html += "<table width=\"100%\"><tr><td>Nick</td><td>Poeng</td><td>Spørsmål besvart</td></tr>";
  for(let i = 0; i < playerdata.length; i++){
    // Only show top 20
    if(i+1 > 20){
      break;
    }
    nick = playerdata[i].player;
    points = playerdata[i].points;
    numquestions = playerdata[i].numquestions;
    html += "<tr><td><b>"+(i+1)+". "+escapeHtml(nick)+"</b></td><td><b>"+escapeHtml(points)+"</b></td><td><b>"+escapeHtml(numquestions)+"</b></td></tr>"
  }
  html += "</table>";
  html += "</p>";
  html += "<p align=\"center\"><button type=\"button\" onclick=\"loadQuestions(); init(); choiceMenu();\">Tilbake til hovedsiden</button> </p>";
  html += "</p>";
	document.getElementById('question').innerHTML = html;
	rerenderMathjax();
}

// Initialize the quiz
function init(){
  questionnumber = 0;
  accumulatedpoints = 0;
  restartClock = 1;

  // Reset answers
  accumulatedmaxpoints = 0;
  for(let i = 0; i < questions.length; i++){
    answers[i] = new Array(questions[i].options.length);
    pointsperquestion[i] = 0;
    maxpointsperquestion[i] = 0;
    for(let j = 0; j < questions[i].options.length; j++){
      accumulatedmaxpoints += questions[i].options[j].points;
      maxpointsperquestion[i] += questions[i].options[j].points;
      if(questions[i].options[j].points == 0){
        answers[i][j] = "unchecked_correct";
      } else {
        answers[i][j] = "unchecked_wrong";
      }
    }
  }
  totalquestions = questions.length;
}

// Extract a random subsample (of the questions)
function getRandomSubarray(arr, size) {
    var shuffled = arr.slice(0), i = arr.length, temp, index;
    while (i--) {
        index = Math.floor((i + 1) * Math.random());
        temp = shuffled[index];
        shuffled[index] = shuffled[i];
        shuffled[i] = temp;
    }
    return shuffled.slice(0, size);
}

// Shuffle an array (for random alternatives)
function shuffleArray(array) {
  for (let i = array.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    const temp = array[i];
    array[i] = array[j];
    array[j] = temp;
  }
  return array;
}

// Load the JSON file 
var totalqindatabase = 0;
function loadQuestions(numq = 10){
  questions = JSON.parse(data);
  totalqindatabase = questions.length;
  questions.sort(function(a, b) { return a.chapter - b.chapter; });
	// Random shuffle of the alternatives
	for(let i = 0; i < questions.length; i++){
		questions[i].options = shuffleArray(questions[i].options);
	}  
	// Random sample of numq = 10 questions
	questions = getRandomSubarray(questions, numq);
  
  totalquestions = questions.length;
  answers = new Array(questions.length);
  pointsperquestion = new Array(questions.length);
  maxpointsperquestion = new Array(questions.length);
}

// When the page loads
window.onload = function() {
  startTimer(time);
  loadQuestions();
  choiceMenu();
  init();
  loadResults();

  // Anchor for automatically loading the page of interest
  // Use timeout as a dirty way of 'ensuring' the result data is read from file before loading
  if(window.location.hash.substr(1) == "lysark"){   
    setTimeout(function () { generateSlides(); }, 0);
  }
  if(window.location.hash.substr(1) == "formler"){   
    setTimeout(function () { generateFormulas(); }, 0);
  }
  if(window.location.hash.substr(1) == "topplista"){   
    setTimeout(function () { makeLeaderboard(); }, 500);
  }
}

var chaptertitles = ["", "Astronomi og astrofysikk: Hva er det?", "En veiviser til stjernehimmelen", "Fra Eudoksos til Ptolemaios", "Astronomi i middelalderen", "Det heliosentriske verdensbildet", "Fysikken i astrofysikk", "Teleskop", "Solsystemet: de indre planetene og månen", "Gassplanetene", "Rusk og rask i solsystemet", "Solen", "Dannelsen av solsystemet", "Livet til stjernene fra vugge til grav", "Eksoplaneter og jakten på liv", "Melkeveien", "Galakser", "Kosmologi"];

function checkall(){
  // Check all boxes. If all are checked then uncheck all
  var allchecked = true;
  for(let i = 1; i < 18; i++){
    allchecked = allchecked && document.getElementById('k'+i).checked;
  }

  for(let i = 1; i < 18; i++){
    document.getElementById('k'+i).checked = !allchecked;
  }
}

function choiceMenu(){
  tmp_questions = JSON.parse(data);
  allcounts = 0;
  counts = new Array(17);
  for(let i = 1; i < 18; i++){
    counts[i] = 0;
  }
  for(let i = 0; i < tmp_questions.length; i++){
    chapter = parseInt(tmp_questions[i].chapter);
    if(chapter > 0 && chapter < 18){
      counts[chapter]++;
      allcounts++;
    }
  }
  html  = "";
  
  html += "<hr/><header class=\"entry-header text-center\"><h2 class=\"entry-title\">Undervisningsmateriale</h2></header><hr/>";
  html += "<p align=\"center\"><img src=\"images/kosmiskreise-feature-1000x667.jpg\" width=\"250px\" style=\"border: 1px solid; box-shadow: 5px 5px #888888;\"><br><br></p>";

  html += "<p>";
  html += "Boken som brukes i dette kurset er <a href=\"https://www.universitetsforlaget.no/astronomi-en-kosmisk-reise-1\" style=\"display: inline\"><i>Astronomi - en kosmisk reise</i></a> av Øystein Elgarøy. For hva som undervises dette semesteret se den offisielle kurssiden for <a href=\"https://www.uio.no/studier/emner/matnat/astro/AST1010/v22/index.html\">Vår 2022</a>.";
  html += "</p>";
  html += "<p align=\"center\"><button type=\"button\" onclick=\"generateSlides();\">Lysark og video fra forelesningene høst 2020</button></p>";
  html += "<p align=\"center\"><button type=\"button\" onclick=\"generateFormulas();\">Formelsamling</button></p>";

  html += "<p align=\"center\"><h2 style=\"text-align: center\">Eksamenstrening</h2></p>";
  html += "<p align=\"center\">";
  html += "<br>Under har vi en quiz, i samme format som den endelige eksamen i kurset, som du kan teste deg selv på om du har fått med deg de viktigste tingene i kurset. Det er total "+totalqindatabase+" spørsmål i databasen du kan bryne deg på.";
  html += "</p>";
  html += "<p>";
  html += "<h3>Velg kapittler</h3>";
  html += "<ul>";
  for(let i = 1; i < 18; i++){
    html += "<li><input type=\"checkbox\" id=\"k"+i+"\" class=\"cbox\">  Kapittel " + i + " <i> - " + chaptertitles[i] + "</i> (<b>" + counts[i] + "</b> spørsmål)";
  }
  html += "<li><input type=\"checkbox\" id=\"kall\" onclick=\"checkall();\" class=\"cbox\"> Velg alle kapittler (<b>"+allcounts+"</b> spørsmål)</li>";
  html += "</ul>";
  html += "</p>";

  html += "<p><h3>Velg antall spørsmål</h3>";
  html += "<ul>";
  html += "<li><input type=\"radio\" name=\"num\" class=\"rbox\" value=\"5\"> 5</li>";
  html += "<li><input type=\"radio\" name=\"num\" class=\"rbox\" value=\"10\" checked> 10</li>";
  html += "<li><input type=\"radio\" name=\"num\" class=\"rbox\" value=\"25\"> 25</li>";
  html += "<li><input type=\"radio\" name=\"num\" class=\"rbox\" value=\"50\"> 50</li>";
  html += "<li><input type=\"radio\" name=\"num\" class=\"rbox\" value=\"100\"> 100 (Eksamen)</li>";
  //html += "<li><input type=\"radio\" name=\"num\" class=\"rbox\" value=\"10000\"> Alle!</li>";
  html += "</ul>";
  html += "</p>";

  html += "<p align=\"center\">";
  html += "<button type=\"button\" onclick=\"generateQuizWrap();\">Start quiz!</button>";
  html += " <button type=\"button\" onclick=\"makeLeaderboard();\">Se topplista</button>";
  html += "</p>";
  html += "<p align=\"center\">";
  html += " <button type=\"button\" onclick=\"feedbackPage();\">Spørsmål / tilbakemelding til oss</button>";
  html += "</p>";

	document.getElementById('question').innerHTML = html;
	rerenderMathjax();  
}

function feedbackPage(){
  html = "";
  html += "<p align=\"center\">";
  html += "<h3 align=\"center\">Spørsmål / feedback</h3>";
  html += "Hvis du har noen spørsmål eller tilbakemeldinger/feilmeldinger anngående denne siden kan du skrive det inn nedenfor og det vil bli sendt til oss (hvis du vil bli kontaktet om dette så husk å gi oss kontakt info):";
  html += "</p>";
  html += "<p align=\"center\">";
  html += "<textarea id=\"comments\" rows=\"7\" style=\"resize: none; width: 80%;\"></textarea>";
  html += "<br><button type=\"button\" onclick=\"send_comments();\">Send tilbakemelding</button>";
  html += "</p>";
  html += "<p align=\"center\"><button type=\"button\" onclick=\"loadQuestions(); init(); choiceMenu();\">Tilbake til hovedsiden</button></p>";
	document.getElementById('question').innerHTML = html;
	rerenderMathjax();  
}

function generateFormulas(){
  html  = "";
  html += "<p><h2 align=\"center\">Formelsamling</h2>På eksamen kan du få spørsmål der du må regne med, eller å resonere med utgangspunkt i, alle disse formlene. Matematikken vil være på barneskolenivå (bortsett fra enkel potensregning). Du trenger heller ikke være ekspert i å løse likninger. Det er absolutt tillatt å prøve å sette inn forskjellige tall og se hvilket tall som gjør at det blir likt på begge sider av likhetstegnet. Det vil bli gitt flere øvingsoppgaver som ligner aktuelle eksamensoppgaver, og du kan få hjelp med disse på gruppetimene. De følgende formlene kan dere risikere å bli konfrontert med på eksamen.<br><br>Symbolet $\\propto$ brukt nedenfor betyr \"proposjonal med\". Når vi sier $A\\propto B$ så betyr det at hvis vi dobbler $B$ så vil $A$ også dobbles. Hvis $A\\propto \\frac{1}{B^2}$ så vil det si at hvis vi dobbler $B$ så vil $A$ minke med en faktor $\\frac{1}{2^2} = 0.25$.</p>"; 

  html += "<p>Liste over formler:<ol>";
  html += "<li><a href=\"#c1\">Keplers tredje lov</a></li>";
  html += "<li><a href=\"#c2\">Tyngdeaksellerasjonen</a></li>";
  html += "<li><a href=\"#c3\">Newtons gravitasjonslov</a></li>";
  html += "<li><a href=\"#c4\">Parallakse</a></li>";
  html += "<li><a href=\"#c5\">Wiens forskyvningslov</a></li>";
  html += "<li><a href=\"#c6\">Stefan-Boltzmanns lov</a></li>";
  html += "<li><a href=\"#c7\">Strålingsfluks som funksjon av avstand</a></li>";
  html += "<li><a href=\"#c8\">Hubbles lov</a></li>";
  html += "<li><a href=\"#c9\">Nøkkeltall</a></li>";
  html += "</ol></p>";

  html += "<p align=\"center\"><img width=\"50%\" src=\"images/pensum1.png\" style=\"border: 1px solid; box-shadow: 5px 5px #888888;\"><br><font size=\"1\">Figur 1: En planet i en elliptisk bane rundt en sol. Middelavstanden mellom planeten og sola er $a$ og tiden planeten bruker på å gjøre et omløp er $P$.</font></p>";
  html += "<p id=\"c1\"><h3>Keplers tredje lov</h3> Keplers tredje lov sier at når vi har et objekt A som går i bane rundt et objekt B (for eksempel planet i bane rundt sola, se figur 1) så er $$P^2 = ka^3$$ hvor $P$ er perioden (omløpstiden), $a$ er middelavstanden mellom objektene og $k$ er en konstant. Dere trenger ikke huske utrykket for $k$, men dere må huske at $k$ avhenger av massene ($k\\propto \\frac{1}{m_A + m_B}$) og at dette kan brukes til å \"veie\" en planet. Dere må huske at i solsystemet så er $k=1$ hvis $P$ måles i år og $a$ i astronomiske enheter. Dere må kunne gjøre enkle utregninger som for eksempel å finne avstanden hvis perioden er gitt.<br><br><b>Eksempel oppgave:</b> En planet går i bane rundt en sol som har halvparten av massen som vår egen sol (så $k=2$). Den har en periode på $4$ år, hva er middelavstanden til sola?<br><br> <b>Løsning:</b> Keplers tredje lov sier at $P^2 = ka^3$ hvor $k=2$ og $P$ er målt i år og $a$ i astronomiske enheter. Vi har $P^2 = 4^2 = 16$ så $16 = 2a^3$ noe som vil si $a^3 = 8$. Vi ser at løsningen er $a=2$ så middelavstanden er $2$ astronomiske enheter.</p>";

  html += "<p id=\"c2\"><h3>Tyngdeaksellerasjonen</h3>Tyngdeaksellerasjonen på overflaten av et objekt (for eksempel planet) er gitt ved $$g = \\frac{GM}{r^2}$$ hvor $M$ er massen til objektet, $r$ er radiusen og $G$ er gravitasjons konstanten. Dere må kunne bruke denne formelen til å si noe om hvordan tyngeaksellerasjonen endrer seg når vi endrer massen eller radiusen (eller begge) og gjøre enkle utregninger basert på denne.<br><br><b>Eksempel oppgave:</b> En planet har dobbel så stor masse som jorda og har samme radius. Hva er tyngdeaksellerasjonen på overflaten?<br><br><b>Løsning:</b> Vi vet at $g_{\\rm planet} = \\frac{GM_{\\rm planet}}{r_{\\rm planet}^2}$ samt at $g_{\\rm jord} = \\frac{GM_{\\rm jord}}{r_{\\rm jord}^2}$. Siden $M_{\\rm planet} = 2M_{\\rm jord}$ og $r_{\\rm planet} = r_{\\rm jord}$ så finner vi at $g_{\\rm planet} = \\frac{2GM_{\\rm jord}}{r_{\\rm jord}^2} = 2g_{\\rm jord}$. Alternativ resonering: siden det kun er massen som varierer og kraften er proposjonal med massen så vil kraften øke med en faktor $2$. Tyngdeaksellerasjonen er dermed dobbelt så stor som på jorda.</p>";

  html += "<p id=\"c3\"><h3>Newtons gravitasjonslov</h3>Kraften som virker mellom to objekter (for eksempel sol og planet) er gitt ved $$F = \\frac{GMm}{r^2}$$ hvor $M$ og $m$ er massene til de to objektene, $r$ er avstanden mellom dem og $G$ er gravitasjonskonstanten. Dere må kunne forklare enkle ting basert på denne som hvordan kraften endrer seg hvis vi endrer massene eller avstanden mellom dem.<br><br><b>Eksempel oppgave:</b> Hvor mye øker gravitasjonskraften mellom to objekter når vi halverer avstanden?<br><br><b>Løsning:</b> Newtons gravitasjonslov sier at $F\\propto \\frac{1}{r^2}$ så hvis vi halverer avstanden så øker kraften med en faktor $\\frac{1}{(1/2)^2} = \\frac{1}{(1/4)} = 4$.</p>";

  html += "<p align=\"center\"><img width=\"50%\" src=\"images/standard_parallakse.png\" style=\"border: 1px solid; box-shadow: 5px 5px #888888;\"><br><font size=\"1\">Figur 2: Parallakse</font></p>";
  html += "<p id=\"c4\"><h3>Parallakse</h3>Hvis vi observerer at et objekt har en parallaksevikel $p$ så er avstanden gitt ved$$d = \\frac{1}{p}$$ hvor $p$ måles i buesekunder og du får avstanden i parsec (1 parsec er ca. 3.3 lysår). Dere må kunne forklare hvordan vi finner avstanden til en stjerne og kunne gjøre enkle utregninger basert på denne.<br><br><b>Eksempel oppgave:</b> Vi observerer parallelakse vinkelen til en stjerne, den er $2$ buesekunder. Hvor langt unna er stjerna?<br><br><b>Løsning:</b> Siden den oppgitte vinkelen er gitt i buesekunder så kan vi sette direkte inn i likningen og finner at $d = \\frac{1}{2} = 0.5$ parsec.</p>";

  html += "<p align=\"center\"><img width=\"50%\" src=\"images/pensum2.png\" style=\"border: 1px solid; box-shadow: 5px 5px #888888;\"><br><font size=\"1\">Figur 3: Spekteret fra et sort legeme: intensiteten av strålingen som funksjon av bølgelengde. Bølgelengden som svarer til toppen av spekteret er den som brukes i Wiens lov til å gi oss temperaturen. Arealet (integralet) under spekteret er strålingsfluksen som kan relateres til temperaturen ved å bruke Stefan-Boltzmanns lov.</font></p>";
  html += "<p id=\"c5\"><h3>Wiens forskyvningslov</h3>Toppen til spektret fra et sort legeme (se figur 3) ligger ved en bølgelengde $$\\lambda = \\frac{b}{T}$$ hvor $T$ er temperaturen (i Kelvin) og $b$ er en konstant. Dere må kunne forklare hvordan dere kan finne temperaturen til sort legeme fra spektret (vi finner bølgelengden som svarer til toppen av spekteret og så finner vi temperaturen ved å bruke formelen). Dere må kunne bruke denne formelen til å forklare hvordan denne bølgelengden endrer seg hvis vi endrer temperaturen (og omvendt).<br><br><b>Eksempel oppgave:</b> Spekteret fra en stjerne har maksimum ved en bølgelengde som er halvparten så stor som den tilsvarende bølgelengden for sola vår. Hva er temperaturen til stjerna?<br><br><b>Løsning:</b> Vi vet at $\\lambda \\propto \\frac{1}{T}$ så $T \\propto \\frac{1}{\\lambda}$. Hvis bølgelengen er halvparten så må temperaturen være større med en faktor $\\frac{1}{(1/2)} = 2$ i forhold til sola vår. Temperaturen til sola er ca. 5800K så temperaturen til stjerna er det dobbelte ca. 11600 K.</p>";

  html += "<p id=\"c6\"><h3>Stefan-Boltzmanns lov</h3>Strålingsfluksen (utstrålt effekt pr. arealenhet, målt i watt per kvadratmeter) fra et sort legeme (se figur 3) er gitt ved $$F = \\sigma T^4$$ hvor $T$ er temperaturen (i Kelvin) og $\\sigma$ er en konstant. Dette er strålingsfluksen på overflaten av objektet. Dere må vite hvordan strålingsfluksen kan finnes fra spekteret (den svarer til arealet som ligger under spekteret). Dere må kunne bruke denne formelen til å si noe om hvordan utsendt stråling endrer seg hvis vi endrer temperaturen.<br><br><b>Eksempel oppgave:</b> Vi har to stjerner. Den første har dobbelt så stor temperatur som den andre, hvor mye sterkere (fluks) stråler den første stjerna med i forhold til den andre?<br><br><b>Løsning:</b> Vi vet at fluksen er gitt ved $F \\propto T^4$ så hvis vi dobbler temperaturen så ser vi at fluksen øker med en faktor $2^4 = 16$. Den første stjerna stråler $16$ ganger sterkere enn den andre stjerna.</p>";

  html += "<p id=\"c7\"><h3>Strålingsfluks som funksjon av avstand</h3>Når et objekt (som sola) stråler mot oss så vil strålingsfluksen vi mottar fra objektet avhenge av hvor langt unna vi observerer objektet fra. Det minker med avstanden $r$ som $$F \\propto \\frac{1}{r^2}$$ Dette er fordi strålingsfluks er effekt per areal og arealet til en kuleoverflate med radius $r$ vokser proposjonalt med $r^2$. Dette forklarer for eksempel hvorfor planeter nærmere sola mottar mer energi fra sola enn planeter lengre unna.<br><br><b>Eksempel oppgave:</b> Jupiter er i en avstand på ca. $5$ AU fra sola. Hvor mye mindre er strålingsfluksen som Jupiter får fra sola sammenliknet med den Jorda vår får?<br><br><b>Løsning:</b> Jorda er i en avstand $1$ AU fra sola så Jupiter er ca. $5$ ganger så langt fra sola som jorda. Siden strålingsfluksen faller av som $\\frac{1}{r^2}$ så er strålingsfluksen en faktor $\\frac{1}{5^2} = \\frac{1}{25}$ mindre på Jupiter. Det vil si at en liten flekk på jordoverflaten vil motta $25$ ganger så mye energi som en tilsvarende flekk på Jupiter.</p>";

  html += "<p id=\"c8\"><h3>Hubbles lov</h3>Den tilsynelatende hastigheten vi observerer at en fjern galakse fjerner seg fra oss med er gitt ved $$v = H_0d$$ hvor $v$ er hastigheten, $d$ er avstanden til galaksen og $H_0$ er Hubble konstanten. Hvis vi antar at $v$ er uendret gjennom universets historie (en grov antagelse) så gir denne formelen at universets alder er $t_0 = \\frac{1}{H_0}$ som er ca. 14 milliarder år (dette stemmer bra med mer nøyaktige utregninger).<br><br><b>Eksempel oppgave:</b> Vi observerer to galakser der den første beveger seg mye raskere bort fra oss enn den andre. Hvilken galakse ligger nærmest jorda?<br><br><b>Løsning:</b> Vi har at $v\\propto d$ så hastigheten øker med avstand. Den første galaksen ligger derfor lengst unna og det er den andre galaksen som ligger nærmest jorda.</p>";

  html += "<p id=\"c9\"><h3>Nøkkeltall</h3>Dere burde huske noen tall som...<ul><li>Sammenhengen mellom grad, bueminutter ($60$ av disse i en grad) og buesekunder ($60$ av disse i et bueminutt, $3600$ av disse i en grad).</li><li>At en parsec er ca. 3.3 lysår.</li><li>At middelavstanden mellom sola og jorda er ca. $150$ millioner kilometer (kalles en astronomisk enhet).</li><li>Sammenhengen mellom Kelvin og Celcius (samme skala, men Kelvin starter på 0 ved ca -273 grader celsius så 27 grader celsius er ca. 300 grader Kelvin).</li><li>At temperaturen til sola er ca. 5800K (også godt å vite at maksimum i solspekteret er ved ca. 500 nanometer som svarer til grønnt lys).</li><li>At universet er ca. 14 milliarder år.</li></ul></p>";
  html += "<p align=\"center\">";
  html += " <button type=\"button\" onclick=\"feedbackPage();\">Spørsmål / tilbakemelding til oss</button>";
  html += "</p>";

  html += "<p align=\"center\"><button type=\"button\" onclick=\"loadQuestions(); init(); choiceMenu();\">Tilbake til hovedsiden</button></p>";
  
  document.getElementById('question').innerHTML = html;
	rerenderMathjax();  
}

function generateQuizWrap(){
  var chapter_array = [];
  // Chapters to have quiz about
  for(let i = 1; i < 18; i++){
    if(document.getElementById('k'+i).checked){
      chapter_array.push(i);
    }
  }
  // Number of questions
  var numq = 10;
	var elements = document.getElementsByName('num');
	for (var i = 0, l = elements.length; i < l; i++){
  	if (elements[i].checked){
    	numq = elements[i].value;
    }
  }

  generateQuiz(chapter_array, numq);
}

// Loop through data and select only questions in the given chapters
function generateQuiz(chapter_array, numq = 10){
  questions = JSON.parse(data);

	if(chapter_array.length == 0){
		alert("Du må velge minst ett kapittel");
		return;
	}

  let tmp = [];
  for(let i = 0; i < questions.length; i++){
    chapter = parseInt(questions[i].chapter);
    if(chapter_array.includes(chapter)){
      tmp.push(questions[i]);
    }
  }
  questions = tmp;

	// Random sample  
  questions = getRandomSubarray(questions, numq);
  
  totalquestions = questions.length;
  answers = new Array(questions.length);
  pointsperquestion = new Array(questions.length);
  maxpointsperquestion = new Array(questions.length);
	init();
	changeQuestion();
}

// Load the current question - set the cur_... variables
function LoadCurQuestion(){
  curquestion = questions[questionnumber];
  curquestion_text = curquestion.questiontext;
  curquestion_options = curquestion.options;
  curquestion_optionstext = new Array(curquestion_options.length);
  curquestion_pointsperoption = new Array(curquestion_options.length);
  for(let i = 0; i < curquestion_options.length; i++){
    curquestion_optionstext[i] = curquestion_options[i].optiontext;
    curquestion_pointsperoption[i] = curquestion_options[i].points;
  }

  // Question image(s)
  curquestion_images = curquestion.images;
  if(curquestion_images != null){
    curquestion_images_url = new Array(curquestion_images.length);
    curquestion_images_caption = new Array(curquestion_images.length);
    for(let i = 0; i < curquestion_images.length; i++){
      curquestion_images_url[i] = curquestion_images[i].url;
      curquestion_images_caption[i] = curquestion_images[i].caption;
    }
  } else {
    // Use fiducial image
    curquestion_images_url = ["images/astronomy-beginners-uk-7f589e4.jpg"];
    curquestion_images_caption = [""];
  }
  // Check if there are more than one correct option
  var n = 0;
  for(let i = 0; i < curquestion_options.length; i++){
    if(curquestion_pointsperoption[i] > 0){
      n += 1;
    }
  }

  curquestion_checkonlyone = "true";
  if(curquestion.multi == "true"){
    curquestion_checkonlyone = "false";
  }
  if(n > 1){
    // Ensure that multi = true if there are more than 1 option
    curquestion_checkonlyone = "false";
  }

  curquestion_id = curquestion.id;
}

// Generate feeback which is the score, a note on how good that is and 
// a list of all questions with the right answers shown
function generate_feedback(){
	tmp = "<hr style=\"border-top: 1px dotted black;\"><h1 align=\"center\">Fasit</h1>";
  for(let i = 0; i < questions.length; i++){
    tmp += "<hr style=\"border-top: 1px dotted black;\">";
    tmp += "<p><b>Spørsmål "+(i+1).toString()+" (ID #"+questions[i].id+"):</b> " + questions[i].questiontext + "</p>";
    if(questions[i].images != null){
      tmp += "<p align=\"center\"><br><img width=\"250px\" src=\""+questions[i].images[0].url+"\" style=\"border: 1px solid; box-shadow: 5px 5px #888888;\"><br></p>";
    }
    for(let j = 0; j < questions[i].options.length; j++){
      if(answers[i][j] == "checked_correct"){
        tmp += "<b><font color=\"green\">+"+questions[i].options[j].points +" poeng. Korrekt svar valgt: " + questions[i].options[j].optiontext + "</font></b><br>";
        tmp += "<br>";
      } else if(answers[i][j] == "checked_wrong"){
        tmp += "<font color=\"red\">-1 poeng. Galt svar valgt: " + questions[i].options[j].optiontext + "</font><br>";
        tmp += "<br>";
      } else if(answers[i][j] == "unchecked_wrong"){
        tmp += "<b><font color=\"red\">0 / "+questions[i].options[j].points+" poeng. Korrekt svar ikke valgt: " + questions[i].options[j].optiontext + "</font></b><br>";
        tmp += "<br>";
      }
    }
    tmp += "<p align=\"center\"><b><u><font color=\"black\">Resultat</u>: "+pointsperquestion[i]+" / "+maxpointsperquestion[i]+" poeng</font></b></p>";
  }
  tmp += "<hr style=\"border-top: 1px dotted black;\">";

  // Feedback based on percentage
  score_percentage = (100.0 * accumulatedpoints / (parseFloat(accumulatedmaxpoints)+0.0001)).toPrecision(2);
  if(accumulatedpoints == accumulatedmaxpoints){
    score_percentage = 100.0;
    if(accumulatedpoints == 0){
      score_percentage = 0.0;
    }
  }
  howgoodimage = "";
  howgood = "<i>";
  if(score_percentage < 25.0){
    howgood += "Nei dette var stusselig! Du står ikke på eksamen med denne innsatsen, her må det leses mye mere!";
    howgoodimage = "images/F.png";
  } else if (score_percentage < 40.0){
    howgood += "Vel, du står nok akkurat, men karakteren er ikke noe å skrive hjem om!";
    howgoodimage = "images/E.png";
  } else if (score_percentage < 55.0){
    howgood += "Helt midt på treet! Du står på eksamen, men må jobbe mere for å få en av de aller beste karakterene!";
    howgoodimage = "images/D.png";
  } else if (score_percentage < 70.0){
    howgood += "Over gjennomsnittet! Med litt mer studering kan du klare å komme opp på en B!";
    howgoodimage = "images/C.png";
  } else if (score_percentage < 90.0) {
    howgood += "Veldig bra jobbet, en solid B! Med litt mer studering kan du nå opp til en A!";
    howgoodimage = "images/B.png";
  } else {
    howgood += "Fantastisk bra jobbet! Med en slik innsats på eksamen så ligger du ann til å få en A!";
    howgoodimage = "images/A.png";
  }
  howgood += "</i>";

  // Show time used and feedback
  var avg_sec_per_question = (parseInt(time_minutes)*60 + parseInt(time_seconds))/questions.length;
  var fast = "";
  if(avg_sec_per_question < 60.0){
    fast = "dette er mer enn raskt nok. Du kan ta deg litt bedre tid hvis du trenger det. Det er viktigere å få ting rett enn å være rask.";
  } else if(avg_sec_per_question > 120.0){
    fast = "dette er litt for tregt for å komme igjennom alle spørsmålene på eksamen. Men det er viktigere å få ting rett enn å være rask.";
  } else {
    fast = "dette er raskt nok til å komme igjennom alle spørsmålene på eksamen.";
  }
  timetext = "<p><u><b>Tid brukt:</b></u> <b>" + time_minutes + ":" + time_seconds + "</b> (<b>"+avg_sec_per_question+"</b> sekund per spørsmål). På eksamen har du typisk gjennomsnittlig 60 sekunder per spørsmål så "+fast+"</p>";

  // Display score and fraction + feedback
  text = "<h1 align=\"center\">Resultat</h1><hr style=\"border-top: 1px dotted black;\">";
	text += "<p><u><b>Poeng:</b></u> Du fikk <b>"+accumulatedpoints.toString()+" / "+accumulatedmaxpoints.toString()+"</b> poeng ("+score_percentage+"%). Vi gir denne en:</p>";
	text += "<p align=\"center\"><img src=\""+howgoodimage+"\" width=\"50%\" style=\"box-shadow: 5px 5px #888888;\"></p>"
	text += "<p>"+howgood+"</p>";
  text += timetext;
  text += "<p align=\"center\">Nick: <input type=\"text\" id=\"nick\" name=\"nick\" size=\"8\" maxlength=\"8\"><button type=\"button\" onclick=\"saveResult(); this.disabled = true; loadResults();\">Lagre resultat</button><br><font size=\"1\">(For topplista. Ingen info annet enn nicket du velger og din poengsum lagres<br>Du vil automatisk bli sendt tilbake her etter at det er gjort)</font></p>";
  text += "<p align=\"center\">";
  text += " <button type=\"button\" onclick=\"init(); changeQuestion()\">Prøv samme quiz igjen!</button>";
  text += " <button type=\"button\" onclick=\"makeLeaderboard();\">Se topplista</button>";
  text += "</p>";
  text += "<p align=\"center\">";
  text += " <button type=\"button\" onclick=\"loadQuestions(); init(); choiceMenu();\">Tilbake til hovedsiden</button>";
  text += " <button type=\"button\" onclick=\"feedbackPage();\">Spørsmål / tilbakemelding til oss</button>";
  text += "</p>";
  text += "<p>"+tmp+"</p>";
  return text;
}

// Save result to file (by callin a PHP script)
function saveResult(){
  var nick = document.getElementById('nick').value;
  // Remove whitespace
  nick = nick.split(' ').join('');
  nick = nick.replace('\t','');
  if(nick == ""){
    alert("Inget nick spesifisert");
    return;
  }
  
  var thisdate = new Date();
  var time = thisdate.getTime();
  var timeused = time_minutes + ":" + time_seconds; // XXX not used
  var points = accumulatedpoints;
  var numquestions = questions.length;
  var hash = nick + points.toString() + numquestions.toString() + time.toString();
  hash = MD5(hash);
  var url = "https://ast1010.wintherscoming.no/save.php?points="+accumulatedpoints+"&nick="+nick+"&numquestions="+numquestions+"&time="+time+"&control="+hash;
  var wnd = window.open(url, "_blank");
      setTimeout(function() {
              wnd.close();
      }, 1000);
}

// A timer
function startTimer(duration) {
    var timer = duration, minutes, seconds;
    setInterval(function () {
        minutes = parseInt(timer/10 / 60, 10);
        seconds = parseInt(timer/10 % 60, 10);
        minutes = minutes < 10 ? "0" + minutes : minutes;
        seconds = seconds < 10 ? "0" + seconds : seconds;
        time_seconds = seconds;
        time_minutes = minutes;
        document.getElementById('safeTimerDisplay').innerHTML = "<b>Tid brukt: " + minutes + ":" + seconds + "</b>";
        timer++;
        if(restartClock == 1){
          clearInterval(timer);
          timer = 0;
          restartClock = 0;
        }
    }, 100);
}

function send_comments(){
  var comments = document.getElementById('comments').value;
  if(comments == ""){
    return;
  }
  comments = comments.replace('&','og');
  var url = "https://ast1010.wintherscoming.no/feedback.php?comments=" + comments;
  var wnd = window.open(url, "_blank");
      setTimeout(function() {
              wnd.close();
      }, 1000);
}

function rerenderMathjax(){
	MathJax.Hub.Queue(["Typeset",MathJax.Hub]);
}

// Change the question
function changeQuestion(){
  // Element to place the html in
  let elem = document.getElementById("question");
  
  // Final question
  if(questionnumber == totalquestions){
		questionnumber = totalquestions;
		elem.innerHTML = generate_feedback();
		rerenderMathjax();
    return;
  }

  // Load the current question (sets the curquestion variables)
  LoadCurQuestion();
  
  // Fetch data about the new question just loaded 
  questionnumber += 1;
  var questiontext = curquestion_text;
  var optionstext = curquestion_optionstext;
  var imagepath = curquestion_images_url[0];
  var caption = curquestion_images_caption[0];
  var alttext = "(velg kun ett alternativ)";
  if(curquestion_checkonlyone == "false"){
    alttext = "(velg ett eller flere alternativ)";
  }

  // Generate the HTML for the current question
  text = "<p id=\"safeTimerDisplay\"><b>Tid brukt: 00:00</b></p>\
    <table style=\"width:100%\"> \
    <tr> \
    <td align=\"center\"><b>Spørsmål "+questionnumber.toString()+" / "+totalquestions.toString()+" (ID #"+curquestion_id+") :</b> "+questiontext+"</td> \
    <br> \
    </tr> \
    <tr> \
    <td align=\"center\"> \
    <img id=\"img1\" width=\"250px\" src=\""+imagepath+"\" onclick=\"enlargeImg()\" style=\"border: 1px solid; box-shadow: 5px 5px #888888;\"><br>" + caption;
  text += "\
    </td> \
    <tr> \
    <td> \
    <b>Alternativer "+alttext+":</b> <br>";

  if(curquestion_checkonlyone == "true"){
    for (var i = 0; i < optionstext.length; i++) { 
      text += "<input type=\"radio\" id=\"option"+(i+1).toString()+"\" name=\"option\" value=\"option"+(i+1).toString()+"\" class=\"rbox\"> "+optionstext[i]+"<br>";
    }
  } else { 
    for (var i = 0; i < optionstext.length; i++) { 
      text += "<input type=\"checkbox\" id=\"option"+(i+1).toString()+"\" name=\"option\" class=\"cbox\"> "+optionstext[i]+"<br>";
    }
  }
  text += "<br>\
  <button type=\"button\" onclick=\"computeScore(); changeQuestion()\">Lever og gå til neste spørsmål</button> \
  <button type=\"button\" onclick=\"computeScore(); questionnumber=totalquestions; changeQuestion();\">Avslutt</button> \
  </td> \
  </tr> \
    </table>";
  elem.innerHTML = text;
	rerenderMathjax();
}

// Computes the score for the current question and adds up total scores
function computeScore(){
  var pointsperoption = curquestion_pointsperoption;

  // Assuming the options have id option1, option2, ...
  var points = 0;
  var maxpoints = 0;
  var student_answers = new Array(curquestion_options.length);
  for(let i = 0; i < pointsperoption.length; i++){

    // Compute id of the checkbox
    var optionname = "option" + (i+1).toString();
    // Check if its checked
    checked = document.getElementById(optionname).checked == true ? 1 : 0;

    // Book-keeping. Record if an alternative is correctly answered
    student_answers[i] = "unchecked_correct";
    if(pointsperoption[i] > 0){
      if(checked == 1){
        student_answers[i] = "checked_correct";
      } else {
        student_answers[i] = "unchecked_wrong";
      }
    }
    if(pointsperoption[i] == 0){
      if(checked == 1){
        student_answers[i] = "checked_wrong";
      }
    }

    // Add up points
    if(pointsperoption[i] > 0){
      points += checked * pointsperoption[i];
    }
    // Subtract for wrong answer
    if(pointsperoption[i] == 0 && checked == 1) {
      points -= 1;
    }
    maxpoints += pointsperoption[i];
  }

  // Store the answers given
  answers[questionnumber-1] = student_answers;

  // We don't allow negative points
  if(points < 0){
    points = 0;
  }
  accumulatedpoints += points;
  pointsperquestion[questionnumber-1] = points;
  //alert("You got " + points.toString() + " / " + maxpoints.toString() +" points. Total so far: " + accumulatedpoints.toString())
}

// URLs to PDFs with slides
var pdfurls = [
  "ast1010_h2020_1.pdf",
  "ast1010_h2020_2.pdf",
  "ast1010_h2020_3.pdf",
  "ast1010_h2020_4.pdf",
  "ast1010_h2020_5.pdf",
  "ast1010_h2020_6.pdf",
  "ast1010_h2020_7.pdf",
  "ast1010_h2020_8.pdf",
  "ast1010_h2020_9.pdf",
  "ast1010_h2020_10.pdf",
  "ast1010_h2020_11.pdf",
  "ast1010_h2020_12.pdf",
  "ast1010_h2020_13.pdf",
  "ast1010_h2020_14.pdf",
  "ast1010_h2020_15.pdf",
  "ast1010_h2020_16.pdf",
  "ast1010_h2020_17.pdf",
  "ast1010_h2020_18.pdf",
  "ast1010_h2020_19.pdf",
  "ast1010_h2020_20.pdf",
  "ast1010_h2020_21.pdf",
  "ast1010_h2020_22.pdf",
  "ast1010_h2020_23.pdf"
  /* Høst 2021
  "forelesning-1--hva-er-astronomi.pdf", 
  "forelesning-2---historie.pdf",
  "forelesning-3--viktig-fysikk.pdf",
  "forelesning-4--viktig-fysikk.pdf",
  "forelesning-5--viktig-fysikk.pdf",
  "forelesning-6--optikk-teleskoper.pdf",
  "forelesning-7--indre-planeter-del1.pdf",
  "forelesning-8--indre-planeter-del2.pdf",
  "forelesning-9--gassplaneter.pdf",
  "forelesning-10--asteroider_kometer_meteorer_kuiperbelt.pdf",
  "forelesning-11--sola.pdf",
  "forelesning-13--dannelsen_av_solsystemet.pdf",
  "forelesning-14--stjerner_innledning.pdf",
  "forelesning-15--stjerneutvikling.pdf",
  "forelesning-16--hvitedverger_supernovaer.pdf",
  "forelesning-17--noeytronstjerner_sorte_hull.pdf",
  "forelesning-11--eksoplaneter-del1.pdf",
  "forelesning-12--eksoplaneter-del2.pdf",
  "forelesning-18--melkeveien.pdf",
  "forelesning-19--galakser.pdf",
  "forelesning-20--kosmologi.pdf",
  "forelesning-20--kosmologi.pdf",
  "forelesning-21--repetisjon.pdf"
   */
];

var videourls = [
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/lilje-AST1010-20200817-101526.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/lilje-AST1010-20200821-141653.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/Forelesning%203%20-%20Viktig%20fysikk.m4v",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/AST1010_En_kosmisk_reise_4.m4v",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/AST1010_En_kosmisk_reise_5.m4v",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/recording_lecture06_Sep2020.mp4", 
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/ast1010_en_kosmisk_reise_7.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/ast1010_en_kosmisk_reise_8.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/recording_lecture09_Sep2020.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/recording_lecture10_Sep2020.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/AST1010_En_kosmisk_reise_12.m4v",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/hansw-AST1010-20200925-141623.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/hansw-AST1010-20200928-101542.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/hansw-AST1010-20201002-141559.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/hansw-AST1010-20201009-141605.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/hansw-AST1010-20201012-101648.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/ast1010-2020-10-16-eksoplaneter_del1.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/ast1010-2020-10-19-eksoplaneter_del2.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/ast1010-melkeveien.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/ast1010-galakser-og-galaksehoper.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/mota-AST1010-20201030-141501.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/mota-AST1010-20201102-101505.mp4",
  "https://www.uio.no/studier/emner/matnat/astro/AST1010/h20/forelesningsvideoer/hansw-AST1010-20201106-141445.mp4"
];

// Title of the lecture in the PDF above
var pdftitle = [
  "Kapittel 1-2:  Hva er astronomi?",
  "Kapittel 3-5:  Historie",
  "Kapittel 6:    Viktig fysikk del 1",
  "Kapittel 6:    Viktig fysikk del 2",
  "Kapittel 6:    Viktig fysikk del 3",
  "Kapittel 7:    Optikk og teleskoper",
  "Kapittel 8:    Indre planeter (Merkur og Venus)",
  "Kapittel 8:    Indre planeter (Jorda, månen, Mars)",
  "Kapittel 9:    Gassplanetene",
  "Kapittel 10:   Rusk og rask i solsystemet",
  "Kapittel 11:   Sola",
  "Kapittel 12:   Dannelsen av solsystemet",
  "Kapittel 13:   Stjerner",
  "Kapittel 13:   Stjernene fra vugge til grav",
  "Kapittel 13:   Hvite dverger og supernovaer",
  "Kapittel 13:   Nøytronstjerner og sorte hull",
  "Kapittel 14:   Eksoplaneter del 1",
  "Kapittel 14:   Eksoplaneter del 2",
  "Kapittel 15:   Melkeveien",
  "Kapittel 16:   Galakser og galaksehoper",
  "Kapittel 17:   Kosmologi del 1",
  "Kapittel 17:   Kosmologi del 2",
  "Kapittel 1-17: Oppsummering av hele kurset"
];

// For quiz question selection
var chapter_in_lectures = [
  [1,2],
  [3,4,5],
  [6],
  [6],
  [6],
  [7],
  [8],
  [8],
  [9],
  [10],
  [11],
  [12],
  [13],
  [13],
  [13],
  [13],
  [14],
  [15],
  [16],
  [17],
  [17],
  [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17]
];

var lecturer = [
  "Per B. Lilje",
  "Per B. Lilje",
  "Boris V. Gudiksen",
  "Boris V. Gudiksen",
  "Boris V. Gudiksen",
  "Luc Rouppe van der Voort",
  "Hans Kristian K. Eriksen",
  "Hans Kristian K. Eriksen",
  "Luc Rouppe van der Voort",
  "Luc Rouppe van der Voort",
  "Boris V. Gudiksen",
  "Hans A. Winther",
  "Hans A. Winther",
  "Hans A. Winther",
  "Hans A. Winther",
  "Hans A. Winther",
  "Sven Wedemeyer",
  "Sven Wedemeyer",
  "Øystein Elgarøy",
  "Øystein Elgarøy",
  "David F. Mota",
  "David F. Mota",
  "Hans A. Winther"
];

function generateSlides(num = 0){
  changePDF("https://ast1010.wintherscoming.no/pdfs/" + pdfurls[parseInt(num)]);

  html = "";
  html += "<p align=\"center\">";
  html += "<h2 align=\"center\">Lysark og video fra forlesningene høst 2020</h2>";
  html += "Klikk på et kapittel for å se lysarkene direkte nedenfor eller trykk på \"Last ned PDF\" for å laste ned. Under lysarkene er det video-opptak fra forelesningen.";
  html += "</p>";

  html += "<p><ul>";
  for(let i = 0; i < pdfurls.length; i++){
    html += "<li><a href=\"#\" onclick=\"generateSlides("+i+");return false;\">"+pdftitle[i]+"</a> med "+lecturer[i]+" (Last ned <a href=\"https://ast1010.wintherscoming.no/pdfs/" + pdfurls[i] + "\">PDF</a>)</li>";
  }
  html += "</ul></p>";
  
  html += "<p align=\"center\">";
  html += "<h2>"+pdftitle[num]+"</h2>";
  html += "<div align=\"center\" id=\"the-container\">";
  html += "  <span>Page: <span id=\"page_num\"></span> / <span id=\"page_count\"></span></span>";
  html += "  <br>";
  html += "  <canvas id=\"the-canvas\"></canvas>";
  html += "  <br>";
  html += "  <button id=\"prev\">Tilbake</button>";
  html += "  <button id=\"next\">Frem</button>";
  html += "  <button id=\"start\">Første side</button>";
  html += "  <button id=\"last\">Siste side</button>";
  html += "  <button id=\"zoomin\">Zoom inn</button>";
  html += "  <button id=\"zoomout\">Zoom ut</button>";
  html += "</div>";
  html += "</p>";
  html += "<p><video controls preload=\"metadata\" width=\"100%\">";
  html += "<source src=\""+videourls[num]+"#t=0.5\" type=\"video/mp4\"></video></p>";

  html += "<p align=\"center\"><button type=\"button\" onclick=\"generateQuiz(chapter_in_lectures["+num+"],10);\">Kjør quiz fra dette kapittlet (kun 10 spørsmål)</button></p>"
  html += "<p align=\"center\">";
  html += " <button type=\"button\" onclick=\"feedbackPage();\">Spørsmål / tilbakemelding til oss</button>";
  html += "</p>";
  html += "<p align=\"center\"><button type=\"button\" onclick=\"loadQuestions(); init(); choiceMenu();\">Tilbake til hovedsiden</button> </p>";

  document.getElementById('question').innerHTML = html;
	rerenderMathjax();
  initPDF(); 
}

</script>

<script type="text/javascript">
  var pdfurl = 'https://ast1010.wintherscoming.no/pdfs/forelesning-1--hva-er-astronomi.pdf';
  var pdfjsLib = window['pdfjs-dist/build/pdf'];
  pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.worker.min.js';
  var pdfDoc = null,
      pageNum = 1,
      pageRendering = false,
      pageNumPending = null,
      canvas = null,
      ctx = null;
  var global_scale = 0.9;

  function changePDF(url){
    pdfurl = url;
    pdfjsLib.getDocument(pdfurl).promise.then(function(pdfDoc_) {
      pdfDoc = pdfDoc_;
      document.getElementById('page_count').textContent = pdfDoc.numPages;
      renderPage(pageNum);
    });
  }

  function renderPage(num) {
    pageRendering = true;
    pdfDoc.getPage(num).then(function(page) {

      var container = document.getElementById('the-container');
      var viewport = page.getViewport({scale: 1.0});
      var scale = global_scale * container.clientWidth / viewport.width;

      viewport = page.getViewport({scale: scale});
      canvas.height = viewport.height;
      canvas.width = viewport.width;
  
      var renderContext = {
        canvasContext: ctx,
        viewport: viewport
      };
      var renderTask = page.render(renderContext);
  
      renderTask.promise.then(function() {
        pageRendering = false;
        if (pageNumPending !== null) {
          renderPage(pageNumPending);
          pageNumPending = null;
        }
      });
    });
    document.getElementById('page_num').textContent = num;
  }
  
  function queueRenderPage(num) {
    if (pageRendering) {
      pageNumPending = num;
    } else {
      renderPage(num);
    }
  }
  
  function onZoomInPage() {
    global_scale *= 1.5;
    queueRenderPage(pageNum);
  }
  
  function onZoomOutPage() {
    global_scale /= 1.5;
    queueRenderPage(pageNum);
  }
  
  function onStartPage() {
    pageNum = 1;
    queueRenderPage(pageNum);
  }
 
  function onPrevPage() {
    if (pageNum <= 1) {
      return;
    }
    pageNum--;
    queueRenderPage(pageNum);
  }
  
  function onNextPage() {
    if (pageNum >= pdfDoc.numPages) {
      return;
    }
    pageNum++;
    queueRenderPage(pageNum);
  }
  
  function onLastPage() {
    pageNum = pdfDoc.numPages;
    queueRenderPage(pageNum);
  }

  function initPDF(){
    pageNum = 1;
    canvas = document.getElementById('the-canvas');
    ctx = canvas.getContext('2d');
    document.getElementById('zoomin').addEventListener('click', onZoomInPage);
    document.getElementById('zoomout').addEventListener('click', onZoomOutPage);
    document.getElementById('start').addEventListener('click', onStartPage);
    document.getElementById('prev').addEventListener('click', onPrevPage);
    document.getElementById('next').addEventListener('click', onNextPage);
    document.getElementById('last').addEventListener('click', onLastPage);
    pdfjsLib.getDocument(pdfurl).promise.then(function(pdfDoc_) {
      pdfDoc = pdfDoc_;
      document.getElementById('page_count').textContent = pdfDoc.numPages;
      renderPage(1);
    });
    setTimeout(onStartPage, 400);
  }
</script>
