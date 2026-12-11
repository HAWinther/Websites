<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script>

<!-- The look of the quiz card, buttons and choices is in style/theme.css (section AST1010 QUIZ) -->

<!-- The general layout of a question -->
<!-- ===== Front page: three cards above the quiz chooser and an About card below it (class ast-front:
     the quiz script hides them while a quiz, the formulas, the leaderboard or the feedback page is shown) ===== -->
<style>
.fp-section{padding:44px 0 8px;}
/* the text column is max 920px; let the front page use the full container width (Bootstrap 3 container sizes) */
@media (min-width:768px){.fp-wide{width:720px;}}
@media (min-width:992px){.fp-wide{width:940px;}}
@media (min-width:1200px){.fp-wide{width:1140px;}}
.body-text-markup p.fp-kicker{font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:#7c3aed;font-weight:600;margin:0 0 6px;}
.fp-section h2.fp-title{font-size:clamp(26px,2.6vw,36px);line-height:1.15;font-weight:700;margin:0 0 12px;color:#0f172a;letter-spacing:-.01em;}
.body-text-markup p.fp-intro{max-width:760px;color:#475569;font-size:17px;margin:0 0 30px;}
.fp-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}
.fp-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;display:flex;flex-direction:column;transition:box-shadow .2s,transform .2s;}
@media (hover:hover){.fp-card:hover{box-shadow:0 10px 30px rgba(15,23,42,.10);transform:translateY(-2px);}}
.fp-art{display:block !important;aspect-ratio:16/10;background:#060912 center/cover no-repeat;}
.fp-copy{padding:22px 24px 22px;display:flex;flex-direction:column;flex:1;}
.fp-copy h3{margin:0 0 8px;font-size:22px;font-weight:700;color:#0f172a;}
.body-text-markup .fp-copy p{color:#475569;font-size:15px;line-height:1.6;margin:0 0 14px;}
.body-text-markup .fp-copy p.fp-meta{font-size:14px;color:#64748b;margin:0 0 18px;}
.fp-links{display:flex;gap:8px;flex-wrap:wrap;margin-top:auto;}
.fp-links a{display:inline-block !important;padding:7px 16px;border-radius:999px;font-size:14px;font-weight:600;text-decoration:none;background:#0f172a;color:#fff !important;transition:background .15s;}
.fp-links a:hover{background:#1e293b;text-decoration:none;}

/* the quiz chooser below the cards: full width, chapters in two columns, question counts on one line */
#question.fp-wide{max-width:none;margin:32px 0 10px;padding:28px 40px 20px;border-radius:12px;}
#question.fp-wide > p[align="center"]:first-of-type{max-width:760px;margin-left:auto;margin-right:auto;}
@media (min-width:860px){#question.fp-wide ul.choice-list:first-of-type{column-count:2;column-gap:28px;}
  #question.fp-wide ul.choice-list:first-of-type li{break-inside:avoid;}}
#question.fp-wide ul.choice-list + h3 + ul.choice-list, #question.fp-wide ul.choice-list:nth-of-type(2){display:flex;flex-wrap:wrap;gap:4px 10px;}
@media (max-width:640px){#question.fp-wide{padding:20px 16px 12px;}}
#question h2.quiz-title{text-align:center;font-size:26px;font-weight:700;margin:6px 0 12px;color:#0f172a;scroll-margin-top:70px;}

/* about card and buttons */
.fp-about-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;margin:40px 0 10px;padding:30px 40px 14px;display:flex;gap:32px;align-items:flex-start;scroll-margin-top:70px;}
.fp-about-card img{width:220px;flex-shrink:0;border-radius:8px;margin-top:6px;}
.fp-about-card p a{display:inline !important;}
.fp-about-card h2{font-size:26px;font-weight:700;margin:0 0 14px;color:#0f172a;}
.fp-about-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin:22px 0 8px;}
.fp-about-btns a{display:inline-flex !important;align-items:center;gap:8px;padding:10px 22px;border-radius:999px;font-weight:600;font-size:15px;text-decoration:none;transition:background .15s,transform .15s;}
.fp-about-btns a:hover{transform:translateY(-1px);text-decoration:none;}
.fp-about-btns .primary{background:#0f172a;color:#fff !important;}
.fp-about-btns .primary:hover{background:#1e293b;}
.fp-about-btns .ghost{border:1px solid #cbd5e1;color:#0f172a !important;}
.fp-about-btns .ghost:hover{background:#f1f5f9;}

@media (max-width:991px){.fp-cards{grid-template-columns:1fr 1fr;}}
@media (max-width:640px){
  .fp-cards{grid-template-columns:1fr;}
  .fp-art{aspect-ratio:1.8/1;}
  .fp-section{padding-top:28px;}
  .fp-about-card{flex-direction:column;gap:14px;padding:22px 20px 8px;margin-top:30px;}
  .fp-about-card img{width:160px;}
  .fp-about-btns a{padding:9px 18px;font-size:14px;}
}
</style>

<section class="fp-section fp-wide ast-front">
  <p class="fp-kicker">Klar til eksamen?</p>
  <h2 class="fp-title">Øv, slå opp og konkurrer</h2>
  <p class="fp-intro">Alt her er gratis og åpent for alle, også om du ikke tar kurset. Lag din egen quiz fra kapitlene du vil øve på, slå opp formlene du trenger, og se hvordan du ligger an mot de andre.</p>

  <div class="fp-cards">
    <article class="fp-card">
      <a class="fp-art" href="#velg" onclick="return astGoToQuiz();" style="background-image:url(images/card_quiz.jpg)" aria-label="Eksamenstrening"></a>
      <div class="fp-copy">
        <h3>Eksamenstrening</h3>
        <p>Velg kapitler og antall spørsmål og ta en quiz i samme format som eksamen. Til slutt får du fasit, poeng og tiden du brukte.</p>
        <p class="fp-meta"><b id="nq-total">Hundrevis av</b> spørsmål fordelt på 17 kapitler.</p>
        <div class="fp-links"><a href="#velg" onclick="return astGoToQuiz();">Lag din quiz</a></div>
      </div>
    </article>

    <article class="fp-card">
      <a class="fp-art" href="index.php#formler" style="background-image:url(images/card_formler.jpg)" aria-label="Formelsamling"></a>
      <div class="fp-copy">
        <h3>Formelsamling</h3>
        <p>Formlene du må kunne regne og resonnere med på eksamen, fra Keplers tredje lov og parallakse til Wiens lov, Stefan&ndash;Boltzmanns lov og Hubbles lov.</p>
        <p class="fp-meta">Med forklaring, eksempler og nøkkeltall.</p>
        <div class="fp-links"><a href="index.php#formler">Se formlene</a></div>
      </div>
    </article>

    <article class="fp-card">
      <a class="fp-art" href="index.php#topplista" style="background-image:url(images/pokal.jpg);background-size:contain;background-color:#fffaf0" aria-label="Topplista"></a>
      <div class="fp-copy">
        <h3>Topplista</h3>
        <p>Lagre poengsummen din under et kallenavn når du er ferdig, og se hvordan du ligger an mot de andre studentene dette semesteret.</p>
        <p class="fp-meta">Over 55&nbsp;000 spørsmål er besvart siden 2022.</p>
        <div class="fp-links"><a href="index.php#topplista">Se topplista</a></div>
      </div>
    </article>
  </div>
</section>

<div id="question"></div>

<section class="fp-about-card fp-wide ast-front" id="om">
  <img src="images/kosmiskreise-feature-1000x667.jpg" alt="Astronomi - en kosmisk reise">
  <div>
    <h2>Om kurset</h2>
    <p>Kurset går hvert semester og er tilgjengelig for alle med generell studiekompetanse (i.e. du kan ta det som enkeltemnestudent). Det eneste som trengs er å melde seg på kurset i StudentWeb og betale semesteravgiften ved UiO. Boken som brukes i AST1010 er <a href="https://www.universitetsforlaget.no/astronomi-en-kosmisk-reise-1"><i>Astronomi - en kosmisk reise</i></a> av Øystein Elgarøy. Se <a href="https://bibsys-k.alma.exlibrisgroup.com/leganto/readinglist/lists/13732204170002204?institute=47BIBSYS_UBO&auth=SAML">UiO : Leganto</a> for fullstendig pensum oversikt. For hva som undervises dette semesteret, se den offisielle kurssiden <a href="https://www.uio.no/studier/emner/matnat/astro/AST1010/v27/">Vår 2027</a>.</p>
  </div>
</section>

<div class="fp-about-btns fp-wide ast-front">
  <a class="primary" href="https://www.uio.no/studier/emner/matnat/astro/AST1010/v27/">Kurssiden vår 2027</a>
  <a class="ghost" href="https://www.universitetsforlaget.no/astronomi-en-kosmisk-reise-1">Boka</a>
  <a class="ghost" href="https://bibsys-k.alma.exlibrisgroup.com/leganto/readinglist/lists/13732204170002204?institute=47BIBSYS_UBO&amp;auth=SAML">Pensum i Leganto</a>
  <a class="ghost" href="index.php#tilbakemelding">Spørsmål / tilbakemelding</a>
</div>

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
function loadResults(){
  playerdata = [];
  
  // Here we use a trick to prevent caching. If no PHP just remove everything after .txt
  fetch('results.php', {cache: 'no-store'})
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

// Escape text from outside (nicknames in the leaderboard) before it is put into the page as HTML
function escapeHtml(str){
  return String(str).replace(/[&<>"']/g, function(c){
    return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
  });
}

// The score function for the leaderboard
function calc_score(points, numquestions){
  return points/numquestions * (1.0 + 0.05*numquestions);
}

function count_unique_nicks(){
  var nicks = new Set();
  var old_nick = "";
  for(let i = 0; i < playerdata.length; i++){
    numquestions = playerdata[i].numquestions;

    // Only include top score for each nick
    nick = playerdata[i].player;
    if(nicks.has(nick)){
      continue;
    }
    nicks.add(nick);
    old_nick = nick;
  }
  return nicks.size;
}

function count_questions_answered(){
  var count = 0;
  for(let i = 0; i < playerdata.length; i++){
    numquestions = playerdata[i].numquestions;
    count += parseInt(numquestions);
  }
  return count;
}

function count_points_gotten(){
  var count = 0;
  for(let i = 0; i < playerdata.length; i++){
    points = playerdata[i].points;
    count += parseInt(points);
  }
  return count;
}

function makeStatistics(){
  html  = "<p align=\"center\"><button type=\"button\" onclick=\"var t=document.getElementById('stat-table'); t.hidden=!t.hidden; this.textContent=t.hidden?'Vis statistikk':'Skjul statistikk';\">Vis statistikk</button></p>";
  html += "<div id=\"stat-table\" hidden>";
  html += "<h3>Statistikk</h3>";
  html += "<table width=\"100%\"><tr><td>Semester:</td><td># spørsmål besvart:</td><td>Poeng fått:</td></tr>";
  html += "<tr><td>Vår 2022</td>  <td>15373</td> <td>14735</td></tr>";
  html += "<tr><td>Høst 2022</td> <td>2771</td>  <td>2292</td></tr>";
  html += "<tr><td>Vår 2023</td>  <td>7423</td>  <td>6384</td></tr>";
  html += "<tr><td>Høst 2023</td>  <td>3117</td>  <td>2857</td></tr>";
  html += "<tr><td>Vår 2024</td>  <td>4289</td>  <td>4425</td></tr>";
  html += "<tr><td>Høst 2024</td>  <td>6818</td>  <td>7222</td></tr>";
  html += "<tr><td>Vår 2025 - Høst 2026</td>  <td>15619</td>  <td>14803</td></tr>";
  html += "<tr><td>Vår 2027</td>  <td>-</td>  <td>-</td></tr>";
  html += "<tr style=\"border-bottom: 1px solid #000;\" colspan=\"3\"></tr>";
  html += "<tr><td><b>Totalt:</b></td>    <td><b>55410</b></td> <td><b>52718</b></td></tr>";
  html += "<tr style=\"border-bottom: 1px solid #000;\" colspan=\"3\"></tr>";
  html += "</table>";
  html += "</div>";
  return html;
}

// Generate the leaderboard
function makeLeaderboard_single(nmin, nmax){
  
  let show_max = 20;
  html  = "<p>";
  html += "<h3>Topp "+show_max+" for "+nmin+"-"+nmax+" spørsmål</h3>";
  html += "<table width=\"100%\"><tr><td>Nick</td><td>Poeng</td><td># spørsmål</td><td>Score:</td></tr>";
  let ii = 0;
  let jj = 0;
  var oldscore = -1;
  var nicks = new Set();
  var old_nick = "";
  for(let i = 0; i < playerdata.length; i++){
    // Only include players with the right question count
    numquestions = playerdata[i].numquestions;
    if(numquestions <= nmin || numquestions > nmax){
      continue;
    }

    // Only include top score for each nick
    nick = playerdata[i].player;
    if(nicks.has(nick)){
      continue;
    }
    nicks.add(nick);
    old_nick = nick;

    // Only show top N
    if(ii+1 <= show_max){
      points = playerdata[i].points;
      score = calc_score(points,numquestions);
      if(score != oldscore){
        jj = ii;
        html += "<tr><td><b>"+(jj+1)+". "+escapeHtml(nick)+"</b></td><td><b>"+escapeHtml(points)+"</b></td><td><b>"+escapeHtml(numquestions)+"</b></td><td><b>"+score.toFixed(2)+"</b></td></tr>"
        jj += 1;
      } else {
        html += "<tr><td><b>=. "+escapeHtml(nick)+"</b></td><td><b>"+escapeHtml(points)+"</b></td><td><b>"+escapeHtml(numquestions)+"</b></td><td><b>"+score.toFixed(2)+"</b></td></tr>"
      }
      oldscore = score;
    }
    ii += 1;
  }
  let count = 0;
  let nickcount = nicks.size;
  for(let i = 0; i < playerdata.length; i++){
    numquestions = playerdata[i].numquestions;
    if(numquestions <= nmin || numquestions > nmax){
      continue;
    }
    count += 1;
  }
  if(count == 0) nickcount = 0;

  html += "</table>";
  html += "<br>Antall poengsummer lagret i denne kategorien: <b>" + count + "</b>. Antall forskjellige nicknames: <b>" + nickcount + "</b>";
  html += "</p>";
  return html;
}

// Things we do every time we rerender the page
function rerenderMathjax(){
	MathJax.Hub.Queue(["Typeset",MathJax.Hub]);
}
function pagechange(){
  showFront(onMainPage);
  onMainPage = false;
	rerenderMathjax();
  window.scrollTo(0, 0);
}

// The hero, the three cards and the About card (class ast-front) are only shown on the main page,
// not while a quiz, the formulas, the leaderboard or the feedback page is shown
var onMainPage = false;
function showFront(show){
  document.querySelectorAll('.ast-front').forEach(function(el){ el.style.display = show ? '' : 'none'; });
  var q = document.getElementById('question');
  if(q) q.classList.toggle('fp-wide', show);   // the quiz chooser uses the full width on the main page
}

// Hero and card buttons: go to the quiz chooser (draw the main page first if we are on another page)
function astGoToQuiz(){
  if(document.getElementById('velg') == null){ loadQuestions(); init(); choiceMenu(); }
  setTimeout(function(){ document.getElementById('velg').scrollIntoView({behavior: 'smooth'}); }, 0);
  return false;
}

function makeLeaderboard(){
  playerdata.sort(function(a, b) { return calc_score(b.points,b.numquestions) - calc_score(a.points,a.numquestions); });

  html  = "<h2>Topplistene Vår 2027</h2>";
  html += "<p>Hvis et nick har flere score så viser vi kun den beste scoren i hver kategori. Det er totalt <b>"+playerdata.length+"</b> poengsummer som er lagret i alle kategorier under <b>"+count_unique_nicks()+"</b> forskjellige nicknames. Totalt har <b>"+count_questions_answered()+"</b> spørsmål blitt besvart og gitt <b>"+count_points_gotten()+"</b> poeng dette semesteret (V27).</p>";
  html += "<p align=\"center\"><img src=\"images/pokal.jpg\" width=\"50%\"></p>";
  html += makeLeaderboard_single(0,25);
  html += makeLeaderboard_single(25,50);
  html += makeLeaderboard_single(50,150);
  html += makeLeaderboard_single(150,250);
  html += makeLeaderboard_single(250,500);
  html += "<p align=\"center\"><button type=\"button\" onclick=\"loadQuestions(); init(); choiceMenu();\">Tilbake til hovedsiden</button> </p>";
  document.getElementById('question').innerHTML = html;
  pagechange();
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
  showPageFromHash(true);
  window.addEventListener('hashchange', function(){ showPageFromHash(false); });
  // A click on a menu link for the page we are on does not change the hash, so handle the click too
  document.querySelectorAll('.navbar a[href*="#"]').forEach(function(a){
    a.addEventListener('click', function(){
      if(a.hash == window.location.hash) setTimeout(function(){ showPageFromHash(false); }, 0);
      if(window.jQuery) jQuery('#main-nav').collapse('hide');
    });
  });
}

// Show the page given by the #anchor in the address
function showPageFromHash(firstload){
  var page = window.location.hash.substr(1);
  if(page == "lysark"){
    setTimeout(function () { generateSlides(); }, 0);
  } else if(page == "formler"){
    setTimeout(function () { generateFormulas(); }, 0);
  } else if(page == "topplista"){
    // Use timeout as a dirty way of 'ensuring' the result data is read from file before loading
    setTimeout(function () { makeLeaderboard(); }, firstload ? 500 : 0);
  } else if(page == "tilbakemelding"){
    setTimeout(function () { feedbackPage(); }, 0);
  } else if(page == "quiz" && !firstload){
    loadQuestions(); init(); choiceMenu();
  } else if((page == "om" || page == "velg") && document.getElementById(page) && document.getElementById(page).offsetParent == null){
    loadQuestions(); init(); choiceMenu();
    setTimeout(function(){ document.getElementById(page).scrollIntoView(); }, 0);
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
  
  html += "<h2 id=\"velg\" class=\"quiz-title\">Lag din egen quiz</h2>";
  html += "<p align=\"center\">";
  html += "Under har vi en quiz, i samme format som den endelige eksamen i kurset, som du kan teste deg selv på om du har fått med deg de viktigste tingene i kurset. Det er total "+totalqindatabase+" spørsmål i databasen du kan bryne deg på.";
  html += "</p>";
  html += "<p>";
  html += "<h3>Velg kapitler</h3>";
  html += "<ul class=\"choice-list\">";
  for(let i = 1; i < 18; i++){
    html += "<li><label class=\"choice\"><input type=\"checkbox\" id=\"k"+i+"\" class=\"cbox\"><span>Kapittel " + i + " <i> - " + chaptertitles[i] + "</i> (<b>" + counts[i] + "</b> spørsmål)</span></label></li>";
  }
  html += "<li><label class=\"choice\"><input type=\"checkbox\" id=\"kall\" onclick=\"checkall();\" class=\"cbox\"><span>Velg alle kapitler (<b>"+allcounts+"</b> spørsmål)</span></label></li>";
  html += "</ul>";
  html += "</p>";

  html += "<p><h3>Velg antall spørsmål</h3>";
  html += "<ul class=\"choice-list\">";
  html += "<li><label class=\"choice\"><input type=\"radio\" name=\"num\" class=\"rbox\" value=\"5\"><span>5</span></label></li>";
  html += "<li><label class=\"choice\"><input type=\"radio\" name=\"num\" class=\"rbox\" value=\"10\" checked><span>10</span></label></li>";
  html += "<li><label class=\"choice\"><input type=\"radio\" name=\"num\" class=\"rbox\" value=\"25\"><span>25</span></label></li>";
  html += "<li><label class=\"choice\"><input type=\"radio\" name=\"num\" class=\"rbox\" value=\"50\"><span>50</span></label></li>";
  html += "<li><label class=\"choice\"><input type=\"radio\" name=\"num\" class=\"rbox\" value=\"100\"><span>100 (Eksamen)</span></label></li>";
  html += "<li><label class=\"choice\"><input type=\"radio\" name=\"num\" class=\"rbox\" value=\"200\"><span>200</span></label></li>";
  html += "<li><label class=\"choice\"><input type=\"radio\" name=\"num\" class=\"rbox\" value=\""+allcounts+"\"><span>Alle ("+allcounts+")</span></label></li>";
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

  html += makeStatistics();

	document.getElementById('question').innerHTML = html;
  var nq = document.getElementById('nq-total');
  if(nq) nq.textContent = allcounts;
  onMainPage = true;
  pagechange();
}

function feedbackPage(){
  html = "";
  html += "<p align=\"center\">";
  html += "<h3 align=\"center\">Spørsmål / feedback</h3>";
  html += "Hvis du har noen spørsmål eller tilbakemeldinger/feilmeldinger anngående denne siden kan du skrive det inn nedenfor og det vil bli sendt til oss (hvis du vil bli kontaktet om dette så husk å gi oss kontakt info):";
  html += "</p>";
  
  html += "<p align=\"center\">";
  html += "<textarea id=\"comments\" rows=\"7\" maxlength=\"10000\" style=\"resize: vertical;\"></textarea>";
  html += "<input type=\"text\" id=\"website\" name=\"website\" tabindex=\"-1\" autocomplete=\"off\" aria-hidden=\"true\" style=\"position:absolute;left:-9999px;\">";
  html += "<br><button type=\"button\" onclick=\"send_comments();\">Send tilbakemelding</button>";
  html += "<br><span id=\"feedbackstatus\" class=\"quiz-status\"></span>";
  html += "</p>";

  html += "<hr>";
  html += "<p>1. <b>Spørsmål:</b> Hei! Jeg lurer på om det kan være galt svar på spørsmålet \"Hva er den antatte mekanismen bak et sol flare?\" (spm 15 om sola). Er ikke svaret at områder med motsatt (og ikke lik) polaritet presses sammen og at dette frigir energi? Står på s.159 i læreboka. Vil gjerne vite om dette er riktig eller galt. <b>Svar:</b> Dette var en typo og er nå endret.</p>";
  html += "<hr>";
  html += "<p>2. <b>Spørsmål:</b> Kan dere legge til et alternativ for å kunne ha quiz med 400 spm slik at man kan prøve seg på alle spørsmålene i ett? <b>Svar:</b> Dette er nå lagt til.</p>";
  html += "<hr>";
  html += "<p>3. <b>Spørsmål:</b> Hei. Er svaret nederst på siden virkelig riktig? Kopernikus mente at planeter beveger seg i sirkelbaner rundt sentrum av solsystemet, men i realiteten beveger planeter seg ikke i sirkelbaner men i ellipser. Så Kopernikus teori om solsystem-modellen går ikke overens med virkeligheten. <b>Svar:</b> ID på spørsmålet var ikke med, men regner med du mener spørsmålet med ID 157. I såfall med <i>Hva er sant om solsystem-modellen foreslått av Kopernikus?</i> så spørres det om hva som er riktige påstander om <u>modellen</u> hans, ikke hva virkeligheten er.</p>";
  html += "<hr>";
  html += "<p>4. <b>Spørsmål:</b> Hei på spørsmål: \"Hvor sterk er gravitasjonen på overflaten av en planet som er fire ganger så massiv som jorda og har en radius som er 1/4 av jordradien?\" Skal ikke svaret her være 64 ganger så høy gravitasjon? Hvis vi bruker Newtons gravitsjonslov: $4 / (1/4)^2 = 64$. <b>Svar:</b> Ja det var en feil i det spørsmålet. Det skulle nok stått $1/2$ (og ikke $1/4$) av jordradien som gir $4 / (1/2)^2 = 16$. Dette er nå fikset.</p>";
  html += "<hr>";
  html += "<p>5. <b>Spørsmål:</b> Hei, Svaret på et av spørsmålene i quizen (§ID 246) sier at sluttproduktet i fisjon skal ha større masse enn det vi startet med. Men hele poenget med fisjon og fusjon er jo at totalmassen er mindre til slutt enn ved begynnelsen, da omdannes massen til energi. Eller har jeg misforstått? <b>Svar:</b> Nei du har rett, dette er en feil i fasiten. Dette er nå fikset.</p>";
  html += "<hr>";
  html += "<p>6. <b>Spørsmål:</b> Hei jeg lurer på om det er mulighet for å dra på ekskursjon for å se på stjerne? Feks i Nordmarka. Ett av målene mine for kurset er å kunne peke ut både karlsvogna og Orions Belte. <b>Svar:</b> Vi har ikke planlagt dette i år, men vi skal ta det med oss videre. Hvis du vil kunne peke ut stjernebilder så finnes det fullt av apper man kan laste ned og peke på himmelen og så viser den deg hva stjernebildene heter og hvor de ligger. Søk etter <i>constalation apps</i> i PlayStore. Et godt eksempel er <a href=\"https://play.google.com/store/apps/details?id=com.noctuasoftware.stellarium_free&hl=en_US&gl=US&pli=1\" style=\"display: inline;\">Stellarium Mobile - Star Map</a>.</p>";
  html += "<hr>";
  html += "<p>7. <b>Spørsmål:</b> Spørsmål §ID211 gir feil svar: Hver gang jeg har svart riktig, fra 0 til  180 (...) har den i fasiten skrevet at jeg har svart et annet galt svar. <b>Svar:</b> Spørsmålet er \"Hvordan defineres breddegrader?\" og breddegrader måles fra -90 (sydpolen) til 90 (nordpolen), see e.g. <a href=\"https://snl.no/breddegrad\" style=\"display: inline;\">her</a>.</p>";
  html += "<hr>";
  html += "<p>8. <b>Spørsmål:</b> På statistikk er nyeste semester registrert som \"Høst 2024\". Dere mener kanskje \"Vår 2024\"? <b>Svar:</b> Takk. Ja det stemmer.</p>";
  html += "<hr>";
  html += "<p>9. <b>Spørsmål:</b> Hei. I kapittel 2, så er det to spørsmål som blir gjentatt. :D <b>Svar:</b> Takk. Dette er nå fikset.</p>";
  html += "<hr>";

  html += "<p align=\"center\"><button type=\"button\" onclick=\"loadQuestions(); init(); choiceMenu();\">Tilbake til hovedsiden</button></p>";
	document.getElementById('question').innerHTML = html;
  pagechange();
}

function generateFormulas(){
  html  = "";
  html += "<p><h2 align=\"center\">Formelsamling</h2>På denne siden så har vi en liste over nyttige formler i kurset. På eksamen kan du få spørsmål der du må regne med, eller å resonere med utgangspunkt i, disse formlene. Hva som er i pensum hvert semester kan endre seg så sjekk den offisielle kurssiden for en oppdatert liste. Matematikken vil være på barneskolenivå (bortsett fra enkel potensregning). Du trenger heller ikke være ekspert i å løse likninger. Det er absolutt tillatt å prøve å sette inn forskjellige tall og se hvilket tall som gjør at det blir likt på begge sider av likhetstegnet. Det vil bli gitt flere øvingsoppgaver som ligner aktuelle eksamensoppgaver, og du kan få hjelp med disse på gruppetimene. De følgende formlene kan dere risikere å bli konfrontert med på eksamen.<br><br>Symbolet $\\propto$ brukt nedenfor betyr \"proposjonal med\". Når vi sier $A\\propto B$ så betyr det at hvis vi dobbler $B$ så vil $A$ også dobbles. Hvis $A\\propto \\frac{1}{B^2}$ så vil det si at hvis vi dobbler $B$ så vil $A$ minke med en faktor $\\frac{1}{2^2} = 0.25$.</p>"; 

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

  html += "<p align=\"center\"><img width=\"50%\" src=\"images/pensum1.png\"><br><font size=\"1\">Figur 1: En planet i en elliptisk bane rundt en sol. Middelavstanden mellom planeten og sola er $a$ og tiden planeten bruker på å gjøre et omløp er $P$.</font></p>";
  html += "<p id=\"c1\"><h3>Keplers tredje lov</h3> Keplers tredje lov sier at når vi har et objekt A som går i bane rundt et objekt B (for eksempel planet i bane rundt sola, se figur 1) så er $$P^2 = ka^3$$ hvor $P$ er perioden (omløpstiden), $a$ er middelavstanden mellom objektene og $k$ er en konstant. Dere trenger ikke huske utrykket for $k$, men dere må huske at $k$ avhenger av massene ($k\\propto \\frac{1}{m_A + m_B}$) og at dette kan brukes til å \"veie\" en planet. Dere må huske at i solsystemet så er $k=1$ hvis $P$ måles i år og $a$ i astronomiske enheter. Dere må kunne gjøre enkle utregninger som for eksempel å finne avstanden hvis perioden er gitt.<br><br><b>Eksempel oppgave:</b> En planet går i bane rundt en sol som har halvparten av massen som vår egen sol (så $k=2$). Den har en periode på $4$ år, hva er middelavstanden til sola?<br><br> <b>Løsning:</b> Keplers tredje lov sier at $P^2 = ka^3$ hvor $k=2$ og $P$ er målt i år og $a$ i astronomiske enheter. Vi har $P^2 = 4^2 = 16$ så $16 = 2a^3$ noe som vil si $a^3 = 8$. Vi ser at løsningen er $a=2$ så middelavstanden er $2$ astronomiske enheter.</p>";

  html += "<p id=\"c2\"><h3>Tyngdeaksellerasjonen</h3>Tyngdeaksellerasjonen på overflaten av et objekt (for eksempel planet) er gitt ved $$g = \\frac{GM}{r^2}$$ hvor $M$ er massen til objektet, $r$ er radiusen og $G$ er gravitasjons konstanten. Dere må kunne bruke denne formelen til å si noe om hvordan tyngeaksellerasjonen endrer seg når vi endrer massen eller radiusen (eller begge) og gjøre enkle utregninger basert på denne.<br><br><b>Eksempel oppgave:</b> En planet har dobbel så stor masse som jorda og har samme radius. Hva er tyngdeaksellerasjonen på overflaten?<br><br><b>Løsning:</b> Vi vet at $g_{\\rm planet} = \\frac{GM_{\\rm planet}}{r_{\\rm planet}^2}$ samt at $g_{\\rm jord} = \\frac{GM_{\\rm jord}}{r_{\\rm jord}^2}$. Siden $M_{\\rm planet} = 2M_{\\rm jord}$ og $r_{\\rm planet} = r_{\\rm jord}$ så finner vi at $g_{\\rm planet} = \\frac{2GM_{\\rm jord}}{r_{\\rm jord}^2} = 2g_{\\rm jord}$. Alternativ resonering: siden det kun er massen som varierer og kraften er proposjonal med massen så vil kraften øke med en faktor $2$. Tyngdeaksellerasjonen er dermed dobbelt så stor som på jorda.</p>";

  html += "<p id=\"c3\"><h3>Newtons gravitasjonslov</h3>Kraften som virker mellom to objekter (for eksempel sol og planet) er gitt ved $$F = \\frac{GMm}{r^2}$$ hvor $M$ og $m$ er massene til de to objektene, $r$ er avstanden mellom dem og $G$ er gravitasjonskonstanten. Dere må kunne forklare enkle ting basert på denne som hvordan kraften endrer seg hvis vi endrer massene eller avstanden mellom dem.<br><br><b>Eksempel oppgave:</b> Hvor mye øker gravitasjonskraften mellom to objekter når vi halverer avstanden?<br><br><b>Løsning:</b> Newtons gravitasjonslov sier at $F\\propto \\frac{1}{r^2}$ så hvis vi halverer avstanden så øker kraften med en faktor $\\frac{1}{(1/2)^2} = \\frac{1}{(1/4)} = 4$.</p>";

  html += "<p align=\"center\"><img width=\"50%\" src=\"images/standard_parallakse.png\"><br><font size=\"1\">Figur 2: Parallakse</font></p>";
  html += "<p id=\"c4\"><h3>Parallakse</h3>Hvis vi observerer at et objekt har en parallaksevikel $p$ så er avstanden gitt ved$$d = \\frac{1}{p}$$ hvor $p$ måles i buesekunder og du får avstanden i parsec (1 parsec er ca. 3.3 lysår). Dere må kunne forklare hvordan vi finner avstanden til en stjerne og kunne gjøre enkle utregninger basert på denne.<br><br><b>Eksempel oppgave:</b> Vi observerer parallelakse vinkelen til en stjerne, den er $2$ buesekunder. Hvor langt unna er stjerna?<br><br><b>Løsning:</b> Siden den oppgitte vinkelen er gitt i buesekunder så kan vi sette direkte inn i likningen og finner at $d = \\frac{1}{2} = 0.5$ parsec.</p>";

  html += "<p align=\"center\"><img width=\"50%\" src=\"images/pensum2.png\"><br><font size=\"1\">Figur 3: Spekteret fra et sort legeme: intensiteten av strålingen som funksjon av bølgelengde. Bølgelengden som svarer til toppen av spekteret er den som brukes i Wiens lov til å gi oss temperaturen. Arealet (integralet) under spekteret er strålingsfluksen som kan relateres til temperaturen ved å bruke Stefan-Boltzmanns lov.</font></p>";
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
  pagechange();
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
  showFront(false);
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

/*
  function showAll(){
    for(let questionnumber = 0; i < curquestion_options.length; questionnumber++){
      curquestion = questions[questionnumber];
      curquestion_text = curquestion.questiontext;
      curquestion_options = curquestion.options;
      curquestion_optionstext = new Array(curquestion_options.length);
      curquestion_pointsperoption = new Array(curquestion_options.length);
      for(let i = 0; i < curquestion_options.length; i++){
        curquestion_optionstext[i] = curquestion_options[i].optiontext;
        curquestion_pointsperoption[i] = curquestion_options[i].points;
      }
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
 */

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

function DoCheckUncheckDisplay(d,dchecked,unchecked){
   if( d.checked == true )
   {
      var divsToHide = document.getElementsByClassName(dchecked);
      for(var i = 0; i < divsToHide.length; i++){
        divsToHide[i].style.visibility = "hidden";
        divsToHide[i].style.display = "none";
      }
      var divsToShow = document.getElementsByClassName(unchecked);
      for(var i = 0; i < divsToShow.length; i++){
        divsToShow[i].style.visibility = "visible";
        divsToShow[i].style.display = "block";
      }
   } else {
      var divsToHide = document.getElementsByClassName(unchecked);
      for(var i = 0; i < divsToHide.length; i++){
        divsToHide[i].style.visibility = "hidden";
        divsToHide[i].style.display = "none";
      }
      var divsToShow = document.getElementsByClassName(dchecked);
      for(var i = 0; i < divsToShow.length; i++){
        divsToShow[i].style.visibility = "visible";
        divsToShow[i].style.display = "block";
      }
   }
}

// Generate feeback which is the score, a note on how good that is and 
// a list of all questions with the right answers shown
function generate_feedback(){
  tmp = "<hr style=\"border-top: 1px dotted black;\"><h1 align=\"center\">Fasit</h1>";
  tmp += "<p>Vis/gjem korrekte svar: <input type=\"checkbox\" id=\"fasit\" name=\"fasit\" onclick=\"DoCheckUncheckDisplay(this,'fasit-display','alternativ-display')\"></p>"
  for(let i = 0; i < questions.length; i++){
    tmp += "<hr style=\"border-top: 1px dotted black;\">";
    tmp += "<p><b>Spørsmål "+(i+1).toString()+" (ID #"+questions[i].id+"):</b> " + questions[i].questiontext + "</p>";
    if(questions[i].images != null){
      tmp += "<p align=\"center\"><br><img width=\"250\" src=\""+questions[i].images[0].url+"\" alt=\"\"><br></p>";
    }
    tmp += "<div class=\"alternativ-display\" style = \"display:none\">";
    for(let j = 0; j < questions[i].options.length; j++){
      tmp += "[" + (j+1) + "] " + questions[i].options[j].optiontext + "<br>";
    }
    tmp += "</div>";
    tmp += "<div class=\"fasit-display\">";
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
    tmp += "</div>";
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
  timetext = "<p><u><b>Tid brukt:</b></u> <b>" + time_minutes + ":" + time_seconds + "</b> (<b>"+Math.round(avg_sec_per_question)+"</b> sekunder per spørsmål). På eksamen har du typisk gjennomsnittlig 60 sekunder per spørsmål så "+fast+"</p>";

  // Display score and fraction + feedback
  text = "<h1 align=\"center\">Resultat</h1><hr style=\"border-top: 1px dotted black;\">";
	text += "<p><u><b>Poeng:</b></u> Du fikk <b>"+accumulatedpoints.toString()+" / "+accumulatedmaxpoints.toString()+"</b> poeng ("+score_percentage+"%). Vi gir denne en:</p>";
	text += "<p align=\"center\"><img src=\""+howgoodimage+"\" width=\"50%\" alt=\"\"></p>"
	text += "<p>"+howgood+"</p>";
  text += timetext;
  text += "<p align=\"center\">Nick: <input type=\"text\" id=\"nick\" name=\"nick\" size=\"8\" maxlength=\"8\"> <button type=\"button\" id=\"savebutton\" onclick=\"saveResult(this);\">Lagre resultat</button><br><span id=\"savestatus\" class=\"quiz-status\"></span><br><font size=\"1\">(For topplista. Ingen info annet enn nicket du velger og din poengsum lagres. Nicket kan ha bokstaver, tall, - og _)</font></p>";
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

// Save result to file (by calling a PHP script in the background)
function saveResult(button){
  var status = document.getElementById('savestatus');
  var nick = document.getElementById('nick').value;
  // Remove whitespace
  nick = nick.replace(/\s+/g, '');
  if(nick == ""){
    status.className = "quiz-status error";
    status.textContent = "Du må skrive inn et nick.";
    return;
  }
  if(!/^[A-Za-z0-9_\-ÆØÅæøå]{1,8}$/.test(nick)){
    status.className = "quiz-status error";
    status.textContent = "Nicket kan bare ha bokstaver, tall, - og _ (maks 8 tegn).";
    return;
  }

  var thisdate = new Date();
  var time = thisdate.getTime();
  var points = accumulatedpoints;
  var numquestions = questions.length;
  // Hash the UTF-8 bytes, as PHP does (otherwise nicks with æ, ø or å never match)
  var hash = MD5(unescape(encodeURIComponent(nick + points.toString() + numquestions.toString() + time.toString())));
  var body = new URLSearchParams({ajax: "1", points: points, nick: nick, numquestions: numquestions, time: time, control: hash});

  if(button) button.disabled = true;
  status.className = "quiz-status";
  status.textContent = "Lagrer...";
  fetch("save.php", {method: "POST", body: body, cache: "no-store"})
    .then(function(response){ return response.text(); })
    .then(function(text){
      if(text.trim() == "OK"){
        status.className = "quiz-status ok";
        status.textContent = "Lagret! Nick: " + nick + ", poeng: " + points + ".";
        loadResults();
      } else {
        status.className = "quiz-status error";
        status.textContent = "Kunne ikke lagre: " + text.replace(/^ERROR:\s*/, "");
        if(button) button.disabled = false;
      }
    })
    .catch(function(){
      status.className = "quiz-status error";
      status.textContent = "Kunne ikke lagre (ingen kontakt med serveren). Prøv igjen.";
      if(button) button.disabled = false;
    });
}

// Tap the image in a question to see it in full width (and tap again to make it small)
function enlargeImg(){
  var img = document.getElementById('img1');
  if(img) img.classList.toggle('enlarged');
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
        var elem = document.getElementById('safeTimerDisplay');
        if(elem){
          elem.innerHTML = "<b>Tid brukt: " + minutes + ":" + seconds + "</b>";
        }
        timer++;
        if(restartClock == 1){
          clearInterval(timer);
          timer = 0;
          restartClock = 0;
        }
    }, 100);
}

function send_comments(){
  var comments = document.getElementById('comments').value.trim();
  var status = document.getElementById('feedbackstatus');
  if(comments == ""){
    return;
  }
  var body = new URLSearchParams();
  body.append("ajax", "1");
  body.append("comments", comments);
  body.append("website", document.getElementById('website').value);
  status.className = "quiz-status";
  status.textContent = "Sender...";
  fetch("feedback.php", {method: "POST", body: body})
    .then(function(response){ return response.text(); })
    .then(function(text){
      if(text.trim() == "OK"){
        status.className = "quiz-status ok";
        status.textContent = "Takk! Tilbakemeldingen er sendt.";
        document.getElementById('comments').value = "";
      } else {
        status.className = "quiz-status error";
        status.textContent = "Kunne ikke sende: " + text.replace(/^ERROR:\s*/, "");
      }
    })
    .catch(function(){
      status.className = "quiz-status error";
      status.textContent = "Kunne ikke sende (ingen kontakt med serveren). Prøv igjen.";
    });
}

// Change the question
function changeQuestion(){
  // Element to place the html in
  let elem = document.getElementById("question");
  
  // Final question
  if(questionnumber == totalquestions){
		questionnumber = totalquestions;
		elem.innerHTML = generate_feedback();
    pagechange();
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
    <img id=\"img1\" width=\"250\" src=\""+imagepath+"\" onclick=\"enlargeImg()\" alt=\"\" title=\"Klikk for å forstørre\"><br>" + caption;
  text += "\
    </td> \
    <tr> \
    <td> \
    <b>Alternativer "+alttext+":</b> <br>";

  if(curquestion_checkonlyone == "true"){
    for (var i = 0; i < optionstext.length; i++) { 
      text += "<label class=\"choice\"><input type=\"radio\" id=\"option"+(i+1).toString()+"\" name=\"option\" value=\"option"+(i+1).toString()+"\" class=\"rbox\"><span>"+optionstext[i]+"</span></label>";
    }
  } else { 
    for (var i = 0; i < optionstext.length; i++) { 
      text += "<label class=\"choice\"><input type=\"checkbox\" id=\"option"+(i+1).toString()+"\" name=\"option\" class=\"cbox\"><span>"+optionstext[i]+"</span></label>";
    }
  }
  text += "<br>\
  <button type=\"button\" onclick=\"computeScore(); changeQuestion()\">Lever og gå til neste spørsmål</button> \
  <button type=\"button\" onclick=\"computeScore(); questionnumber=totalquestions; changeQuestion();\">Avslutt</button> \
  </td> \
  </tr> \
    </table>";
  elem.innerHTML = text;
  pagechange();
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
  showFront(false);
  changePDF("https://ast1010.wintherscoming.no/pdfs/" + pdfurls[parseInt(num)]);

  html = "";
  html += "<p align=\"center\">";
  html += "<h2 align=\"center\">Lysark og video fra forlesningene høst 2020</h2>";
  html += "For \"ferske\" videoer og lysark fra dette semesteret se den offisielle kurssiden <a href=\"https://www.uio.no/studier/emner/matnat/astro/AST1010/v27/timeplan/index.html#FOR\">Vår 2027 - Timeplan</a>. Hvis du tar kurset dette semesteret så er det disse du burde følge.<br><br>";
  html += "Nedenfor er en liste over forelesninger fra høst 2020. Disse er tilgjengelig for alle, selv de som ikke er oppmeldt til kurset. Klikk på et kapittel for å se lysarkene direkte i browseren. Under lysarkene er det video-opptak fra forelesningen hvis du vil se foreleser gå igjennom lysarkene.";
  html += "</p>";

  html += "<p><ul>";
  for(let i = 0; i < pdfurls.length; i++){
    html += "<li><a href=\"#\" onclick=\"generateSlides("+i+");return false;\">"+pdftitle[i]+"</a> med "+lecturer[i]+"</li>";
    //html += "<li><a href=\"#\" onclick=\"generateSlides("+i+");return false;\">"+pdftitle[i]+"</a> med "+lecturer[i]+" (Last ned <a href=\"https://ast1010.wintherscoming.no/pdfs/" + pdfurls[i] + "\">PDF</a>)</li>";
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
  html += "  <br>";
  html += "  <button id=\"lastned\">Last ned PDF</button>";
  html += "</div>";
  html += "</p>";
  html += "<p align=\"center\"><video controls preload=\"metadata\" width=\"100%\">";
  html += "<source src=\""+videourls[num]+"#t=0.5\" type=\"video/mp4\"></video><br><button onclick=\"downloadVideo("+num+");\">Last ned video</button></p>";

  html += "<p align=\"center\"><button type=\"button\" onclick=\"generateQuiz(chapter_in_lectures["+num+"],10);\">Kjør quiz fra dette kapittlet (kun 10 spørsmål)</button></p>"
  html += "<p align=\"center\">";
  html += " <button type=\"button\" onclick=\"feedbackPage();\">Spørsmål / tilbakemelding til oss</button>";
  html += "</p>";
  html += "<p align=\"center\"><button type=\"button\" onclick=\"loadQuestions(); init(); choiceMenu();\">Tilbake til hovedsiden</button> </p>";

  document.getElementById('question').innerHTML = html;
  initPDF(); 
}

function downloadVideo(num){
  var url = videourls[num];
  window.open(url, '_blank');
}

</script>

<script type="text/javascript">
  var pdfurl = 'https://ast1010.wintherscoming.no/pdfs/forelesning-1--hva-er-astronomi.pdf';
  var pdfjsLib = window['pdfjs-dist/build/pdf'];
  if (pdfjsLib) pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.worker.min.js';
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
  
  function onDownloadPage() {
    window.open(pdfurl, '_blank');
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
    document.getElementById('lastned').addEventListener('click', onDownloadPage);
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
