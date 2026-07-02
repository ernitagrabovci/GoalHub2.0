export const dt = {
  /* ─── Navigation / Sidebar ──────────────────────── */
  nav: {
    dashboard: { sq: "Pasqyra", en: "Dashboard" },
    klubi: { sq: "Klubi", en: "Club" },
    perdoruesit: { sq: "Përdoruesit", en: "Users" },
    ekipet: { sq: "Ekipet", en: "Teams" },
    lojtaret: { sq: "Lojtarët", en: "Players" },
    financat: { sq: "Financat", en: "Finance" },
    abonimi: { sq: "Abonimi", en: "Subscription" },
    komunikimet: { sq: "Komunikimet", en: "Chat" },
    raportet: { sq: "Raportet", en: "Reports" },
    cilesimet: { sq: "Cilësimet", en: "Settings" },
    planBadge: { sq: "Plan {plan}", en: "Plan {plan}" },
  },
  sections: {
    main: { sq: "Kryesorja", en: "Main" },
    management: { sq: "Menaxhimi", en: "Management" },
    finance: { sq: "Financat & Raportet", en: "Finance & Reports" },
    system: { sq: "Sistemi", en: "System" },
  },

  /* ─── Dashboard Header / Page Meta ───────────────── */
  pageSubtitles: {
    dashboard: { sq: "Statistikat dhe përmbledhja e klubit", en: "Club stats & overview" },
    klubi: { sq: "Profili, sezoni, fushat e stërvitjes", en: "Profile, seasons, training fields" },
    perdoruesit: { sq: "Rolet, llogaritë, ftesa", en: "Roles, accounts, invitations" },
    ekipet: { sq: "Ekipet, trajnerët, transferimet", en: "Teams, coaches, transfers" },
    lojtaret: { sq: "Lojtarët, kontratat, licencimi", en: "Players, contracts, licensing" },
    financat: { sq: "Raportet financiare, pagesat, abonimi", en: "Reports, payments, subscriptions" },
    abonimi: { sq: "Plani, faturat, mënyra e pagesës", en: "Plan, invoices, payment method" },
    komunikimet: { sq: "Njoftime, mesazhe, kanale", en: "Chat, notifications, channels" },
    raportet: { sq: "Prezenca, performanca, logjet", en: "Attendance, performance, logs" },
    cilesimet: { sq: "Cilësimet globale, integrimet, backup", en: "Global settings, integrations, backup" },
  },
  loading: { sq: "Duke u ngarkuar...", en: "Loading..." },
  welcome: { sq: "Mirë se erdhe, {name}", en: "Welcome back, {name}" },
  export: { sq: "Eksporto", en: "Export" },
  addUser: { sq: "Shto përdorues", en: "Add user" },

  /* ─── Dashboard Stats ───────────────────────────── */
  stats: {
    activePlayers: { sq: "Lojtarët aktivë", en: "Active players" },
    totalTeams: { sq: "Ekipet", en: "Teams" },
    monthlyRevenue: { sq: "Të ardhura (Mars)", en: "Revenue (March)" },
    totalUsers: { sq: "Përdoruesit total", en: "Total users" },
    inSystem: { sq: "Në sistem", en: "In system" },
    collected: { sq: "{amount}€ të mbledhura", en: "{amount}€ collected" },
    awaitingApproval: { sq: "{count} presin aprovim", en: "{count} pending" },
    pendingRegistrations: { sq: "{count} kërkesa regjistrimi të reja presin aprovimin — shiko tani", en: "{count} registration requests pending — view now" },
  },

  /* ─── Common actions / labels ───────────────────── */
  common: {
    shikoTeGjitha: { sq: "Shiko të gjitha", en: "View all" },
    paTeDhena: { sq: "Nuk ka të dhëna", en: "Nothing here" },
    ruaj: { sq: "Ruaj", en: "Save" },
    anulo: { sq: "Anulo", en: "Cancel" },
    fshij: { sq: "Fshij", en: "Delete" },
    ndrysho: { sq: "Ndrysho", en: "Change" },
    edito: { sq: "Edito", en: "Edit" },
    mbyll: { sq: "Mbyll", en: "Close" },
    konfirmo: { sq: "Konfirmo", en: "Confirm" },
    poAnulo: { sq: "Po, anulo", en: "Yes, cancel" },
    aktiv: { sq: "Aktiv", en: "Active" },
    joAktiv: { sq: "Jo aktiv", en: "Inactive" },
    derguar: { sq: "Dërguar", en: "Sent" },
    marre: { sq: "Marrë", en: "Received" },
    dukeUngarkuar: { sq: "Duke u ngarkuar...", en: "Loading..." },
  },

  /* ─── Klubi (Club) Module ───────────────────────── */
  klubi: {
    subPages: {
      profili: { sq: "Profili", en: "Profile" },
      sezoni: { sq: "Sezoni", en: "Season" },
      fushat: { sq: "Fushat", en: "Training Fields" },
    },
    profili: {
      titulli: { sq: "Profili i Klubit", en: "Club Profile" },
      emriKlubit: { sq: "Emri i Klubit", en: "Club Name" },
      themelimi: { sq: "Viti i themelimit", en: "Founded" },
      federata: { sq: "Federata", en: "Federation" },
      kategoria: { sq: "Kategoria", en: "Category" },
      ngjyrat: { sq: "Ngjyrat e klubit", en: "Club Colors" },
      email: { sq: "Email-i", en: "Email" },
      telefoni: { sq: "Telefoni", en: "Phone" },
      adresa: { sq: "Adresa", en: "Address" },
      logo: { sq: "Logoja", en: "Logo" },
      rrjeteSociale: { sq: "Rrjetet sociale", en: "Social" },
      historiku: { sq: "Historiku i klubit", en: "Club History" },
      vendosniLlogjoten: { sq: "Vendosni logon e klubit këtu", en: "Drop club logo here" },
      ruajProfilin: { sq: "Ruaj profilin", en: "Save Profile" },
      profiliRuajtur: { sq: "Profili i klubit u ruajt!", en: "Club profile saved!" },
    },
    sezoni: {
      sezoniAktual: { sq: "Sezoni Aktual", en: "Current Season" },
      historia: { sq: "Historiku i sezoneve", en: "Season History" },
      sezonRi: { sq: "+ Sezon i ri", en: "+ New Season" },
      mbyllSezonin: { sq: "Mbyll sezonin", en: "End Season" },
      ndeshje: { sq: "Ndeshje", en: "Matches" },
      gola: { sq: "Gola", en: "Goals" },
      lojtare: { sq: "Lojtarë", en: "Players" },
      fitore: { sq: "Fitore", en: "Wins" },
      barazime: { sq: "Barazime", en: "Draws" },
      humbje: { sq: "Humbje", en: "Losses" },
      arkivuar: { sq: "Arkivuar", en: "Archived" },
      emriSezonit: { sq: "Emri i sezonit", en: "Season Name" },
      dataFillimit: { sq: "Data e fillimit", en: "Start Date" },
      dataMbarimit: { sq: "Data e mbarimit", en: "End Date" },
      konfirmoMbyllje: { sq: "A jeni të sigurt që doni ta mbyllni këtë sezon?", en: "End this season?" },
      sezoniHapur: { sq: "Sezoni \"{name}\" u hap me sukses!", en: "Season \"{name}\" is now open!" },
      sezoniMbyllur: { sq: "Sezoni u mbyll dhe u arkivua!", en: "Season ended and archived!" },
    },
    fushat: {
      titulli: { sq: "Fushat e stërvitjes", en: "Training Fields" },
      shtoFushe: { sq: "+ Shto fushë", en: "+ Add Field" },
      kapaciteti: { sq: "Kapaciteti", en: "Capacity" },
      siperfaqja: { sq: "Sipërfaqja", en: "Surface" },
      permasat: { sq: "Përmasat", en: "Dimensions" },
      ndricimi: { sq: "Ndriçimi", en: "Lighting" },
      dhomatNderrimi: { sq: "Dhomat e ndërrimit", en: "Locker Rooms" },
      mirëmbajtje: { sq: "Mirëmbajtje", en: "Maintenance" },
      konfirmoFshirje: { sq: "A jeni të sigurt që doni ta fshini këtë fushë?", en: "Delete this field?" },
      fushatFshire: { sq: "Fusha u fshi!", en: "Field deleted!" },
    },
  },

  /* ─── Përdoruesit (Users) Module ──────────────────── */
  perdoruesit: {
    subPages: {
      lista: { sq: "Lista e përdoruesve", en: "Users" },
      krijo: { sq: "Krijo llogari", en: "New Account" },
      rolet: { sq: "Menaxhimi i roleve", en: "Roles" },
      aprovimi: { sq: "Aprovimi", en: "Approvals" },
      statusi: { sq: "Statusi i llogarisë", en: "Status" },
      loga: { sq: "Loga e aktivitetit", en: "Activity" },
    },
    statCards: {
      total: { sq: "Gjithsej", en: "Total" },
      aktiv: { sq: "Aktivë", en: "Active" },
      bllokuar: { sq: "Bllokuar", en: "Blocked" },
      nePritje: { sq: "Në pritje", en: "Pending" },
    },
    tabela: {
      emri: { sq: "Emri", en: "Name" },
      email: { sq: "Email", en: "Email" },
      roli: { sq: "Roli", en: "Role" },
      ekipi: { sq: "Ekipi", en: "Team" },
      statusi: { sq: "Statusi", en: "Status" },
      data: { sq: "Data", en: "Date" },
      veprime: { sq: "Veprime", en: "Actions" },
    },
    lista: {
      titulli: { sq: "Lista e përdoruesve", en: "User List" },
      filtroEmri: { sq: "Kërko me emër ose email...", en: "Search by name or email..." },
      teGjithaRolet: { sq: "Të gjitha rolet", en: "All Roles" },
      teGjithaEkipet: { sq: "Të gjitha ekipet", en: "All Teams" },
      teGjithaStatuset: { sq: "Të gjitha statuset", en: "All Statuses" },
      eksportoListen: { sq: "Eksporto listën", en: "Export" },
    },
    krijo: {
      titulli: { sq: "Krijo llogari të re", en: "Create New Account" },
    },
    rolet: {
      titulli: { sq: "Menaxhimi i roleve", en: "Role Management" },
    },
    aprovimi: {
      titulli: { sq: "Aprovimi i kërkesave", en: "Approval Requests" },
      prano: { sq: "Prano", en: "Approve" },
      refuzo: { sq: "Refuzo", en: "Reject" },
    },
    statusi: {
      titulli: { sq: "Statusi i llogarisë", en: "Account Status" },
    },
    loga: {
      titulli: { sq: "Loga e aktivitetit", en: "Activity Log" },
      filtrimi: { sq: "Filtro sipas llojit", en: "Filter by type" },
    },
  },

  /* ─── Ekipet (Teams) Module ───────────────────────── */
  ekipet: {
    subPages: {
      lista: { sq: "Lista e ekipeve", en: "Teams" },
      krijo: { sq: "Krijo ekip të ri", en: "New Team" },
      menaxho: { sq: "Menaxhimi i ekipit", en: "Manage" },
      transferimet: { sq: "Transferimet", en: "Transfers" },
      statistikat: { sq: "Statistikat", en: "Stats" },
    },
    lista: {
      titulli: { sq: "Lista e ekipeve", en: "Team List" },
    },
    krijo: {
      titulli: { sq: "Krijo ekip të ri", en: "Create New Team" },
    },
    menaxho: {
      titulli: { sq: "Menaxhimi i ekipit", en: "Team Management" },
    },
  },

  /* ─── Lojtaret (Players) Module ───────────────────── */
  lojtaret: {
    subPages: {
      regjistro: { sq: "Regjistro lojtar", en: "New Player" },
      lista: { sq: "Lista e lojtarëve", en: "Players" },
      profili: { sq: "Profili i lojtarit", en: "Profile" },
      statistikat: { sq: "Statistikat", en: "Stats" },
      mjekesore: { sq: "Kartela mjekësore", en: "Medical" },
      dokumentet: { sq: "Dokumentet", en: "Documents" },
      vlereesimet: { sq: "Vlerësimet", en: "Ratings" },
    },
    regjistro: {
      titulli: { sq: "Regjistro lojtar të ri", en: "Register New Player" },
    },
    lista: {
      titulli: { sq: "Lista e lojtarëve", en: "Player List" },
    },
    profili: {
      titulli: { sq: "Profili i lojtarit", en: "Player Profile" },
    },
    statistikat: {
      titulli: { sq: "Statistikat e lojtarëve", en: "Player Statistics" },
    },
    mjekesore: {
      titulli: { sq: "Kartela mjekësore", en: "Medical Records" },
    },
    dokumentet: {
      titulli: { sq: "Dokumentet e lojtarëve", en: "Player Documents" },
    },
    vlereesimet: {
      titulli: { sq: "Vlerësimet e lojtarëve", en: "Player Ratings" },
    },
  },

  /* ─── Financat (Finances) Module ──────────────────── */
  financat: {
    subPages: {
      pasqyra: { sq: "Pasqyra", en: "Overview" },
      kuotat: { sq: "Kuotat", en: "Fees" },
      shpenzimet: { sq: "Shpenzimet", en: "Expenses" },
      faturat: { sq: "Faturat", en: "Billing" },
      raportet: { sq: "Raportet", en: "Reports" },
    },
  },

  /* ─── Abonimi (Subscription) Module ───────────────── */
  abonimi: {
    subPages: {
      plani: { sq: "Plani im", en: "Plan" },
      faturat: { sq: "Faturat", en: "Invoices" },
      pagesa: { sq: "Pagesa", en: "Payment" },
    },
  },

  /* ─── Komunikimet (Communications) Module ──────────── */
  komunikimet: {
    subPages: {
      njoftimet: { sq: "Njoftimet", en: "Notifications" },
      mesazhet: { sq: "Mesazhet", en: "Inbox" },
      kanalet: { sq: "Kanalet", en: "Channels" },
      emailet: { sq: "Emailet", en: "Emails" },
    },
  },

  /* ─── Raportet (Reports) Module ───────────────────── */
  raportet: {
    subPages: {
      lojtaret: { sq: "Lojtarët", en: "Players" },
      ndeshjet: { sq: "Ndeshjet", en: "Matches" },
      financiare: { sq: "Financiare", en: "Financial" },
      aktiviteti: { sq: "Aktiviteti", en: "Activity" },
    },
  },

  /* ─── Cilësimet (Settings) Module ─────────────────── */
  cilesimet: {
    subPages: {
      klubi: { sq: "Klubi", en: "Club" },
      sezoni: { sq: "Sezoni", en: "Season" },
      llogaria: { sq: "Llogaria", en: "Account" },
      njoftimet: { sq: "Njoftimet", en: "Notifications" },
      siguria: { sq: "Siguria", en: "Security" },
    },
  },

  /* ─── Search / Misc ──────────────────────────────── */
  kerko: { sq: "Kërko...", en: "Search..." },
  filter: { sq: "Filtro", en: "Filter" },
  teGjitha: { sq: "Të gjitha", en: "All" },
  asgje: { sq: "Asgjë këtu.", en: "Nothing here." },
  moduleComingSoon: { sq: "Ky modul do të ndërtohet në hapin tjetër të prototipimit.", en: "This module will be built in the next prototyping step." },
};
