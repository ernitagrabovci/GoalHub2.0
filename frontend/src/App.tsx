import { Routes, Route } from "react-router-dom";
import Layout from "@/components/Layout";
import Home from "@/pages/Home";
import Features from "@/pages/Features";
import Players from "@/pages/Players";
import Trainers from "@/pages/Trainers";
import Parents from "@/pages/Parents";
import Pricing from "@/pages/Pricing";
import About from "@/pages/About";
import Contact from "@/pages/Contact";
import Login from "@/pages/Login";
import Signup from "@/pages/Signup";
import Privacy from "@/pages/Privacy";
import Terms from "@/pages/Terms";
import Academy from "@/pages/Academy";
import Drills from "@/pages/Drills";
import Medical from "@/pages/Medical";
import Payments from "@/pages/Payments";
import Communications from "@/pages/Communications";
import DashboardRedirect from "@/pages/DashboardRedirect";
import PaymentSetup from "@/pages/PaymentSetup";
import Messages from "@/pages/Messages";

function App() {
  return (
    <Routes>
      <Route element={<Layout />}>
        <Route path="/" element={<Home />} />
        <Route path="/features" element={<Features />} />
        <Route path="/players" element={<Players />} />
        <Route path="/trainers" element={<Trainers />} />
        <Route path="/parents" element={<Parents />} />
        <Route path="/pricing" element={<Pricing />} />
        <Route path="/about" element={<About />} />
        <Route path="/contact" element={<Contact />} />
        <Route path="/privacy" element={<Privacy />} />
        <Route path="/terms" element={<Terms />} />
        <Route path="/academy" element={<Academy />} />
        <Route path="/drills" element={<Drills />} />
        <Route path="/medical" element={<Medical />} />
        <Route path="/payments" element={<Payments />} />
        <Route path="/communications" element={<Communications />} />
      </Route>
      <Route element={<Layout simplifiedNav />}>
        <Route path="/login" element={<Login />} />
        <Route path="/signup" element={<Signup />} />
      </Route>
      <Route path="/dashboard" element={<DashboardRedirect />} />
      <Route path="/setup/payment" element={<PaymentSetup />} />
      <Route path="/messages" element={<Messages />} />
    </Routes>
  );
}

export default App;
