import { useEffect, useState } from "react";
import { Toaster, toast } from "react-hot-toast";
import { 
  LayoutDashboard, 
  Users, 
  Droplets, 
  Sparkles, 
  FileText, 
  LogOut,
  Plus,
  Minus,
  Power,
  Settings,
  Thermometer,
  TrendingUp,
  Calendar,
  Clock,
  CheckCircle2,
  XCircle,
  AlertCircle,
  RefreshCw,
  ShoppingCart,
  Edit,
  Trash2
} from "lucide-react";
import { LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer, BarChart, Bar } from "recharts";
import AdminLogin from "./adminlogin.jsx";
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from "../../components/ui/card";
import { Button } from "../../components/ui/button";
import { Input } from "../../components/ui/input";
import { Select } from "../../components/ui/select";
import { Badge } from "../../components/ui/badge";
import { Switch } from "../../components/ui/switch";

const API_BASE_URL = import.meta.env.VITE_API_URL;
const ADMIN_API_KEY = import.meta.env.VITE_ADMIN_API_KEY;

export default function Admin() {
  const [poolStatus, setPoolStatus] = useState(null);
  const [weather, setWeather] = useState(null);
  const [activeTab, setActiveTab] = useState("dashboard");
  const [customCapacity, setCustomCapacity] = useState("");

  // Workers
  const [workers, setWorkers] = useState([]);
  const [activeWorkers, setActiveWorkers] = useState([]);
  const [newWorker, setNewWorker] = useState({ name: "", role: "nadador_salvador" });
  const [loadingWorkers, setLoadingWorkers] = useState(false);
  const [workerRoleFilter, setWorkerRoleFilter] = useState("");
  const [editingWorker, setEditingWorker] = useState(null);

  // Water Quality
  const [waterQuality, setWaterQuality] = useState({ criancas: null, adultos: null });
  const [waterHistory, setWaterHistory] = useState([]);
  const [newMeasurement, setNewMeasurement] = useState({ poolType: "criancas", phLevel: "", temperature: "" });
  const [historyDateRange, setHistoryDateRange] = useState({ start: "", end: "" });

  // Cleanings
  const [cleanings, setCleanings] = useState(null);
  const [newCleaning, setNewCleaning] = useState({ cleaningType: "balnearios", notes: "" });

  // Reports & Visits
  const [visits, setVisits] = useState([]);
  const [reports, setReports] = useState([]);
  const [shiftStats, setShiftStats] = useState([]);
  const [shiftDateRange, setShiftDateRange] = useState({ 
    start: new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0],
    end: new Date(new Date().getFullYear(), new Date().getMonth() + 1, 0).toISOString().split('T')[0]
  });

  // Shopping List
  const [shoppingItems, setShoppingItems] = useState([]);
  const [newShoppingItem, setNewShoppingItem] = useState({ name: "", category: "bar" });
  const [editingItem, setEditingItem] = useState(null);
  const [shoppingFilter, setShoppingFilter] = useState("");

  const isAuthed = localStorage.getItem("pool_admin_auth") === "true";

  if (!isAuthed) {
    return <AdminLogin onLogin={() => window.location.reload()} />;
  }

  const fetchData = async () => {
    try {
      const [poolRes, weatherRes] = await Promise.all([
        fetch(`${API_BASE_URL}/api/pool/status`),
        fetch(`${API_BASE_URL}/api/weather/current`),
      ]);
      if (!poolRes.ok) throw new Error("Erro ao carregar estado da piscina.");
      if (!weatherRes.ok) throw new Error("Erro ao carregar meteorologia.");
      setPoolStatus(await poolRes.json());
      setWeather(await weatherRes.json());
    } catch (err) {
      toast.error(err.message);
    }
  };

  const fetchWorkers = async () => {
    try {
      setLoadingWorkers(true);
      const res = await fetch(`${API_BASE_URL}/api/workers`, {
        headers: { "X-Admin-Key": ADMIN_API_KEY },
      });
      if (res.ok) {
        const data = await res.json();
        setWorkers(data);
      }
    } catch (err) {
      toast.error("Erro ao carregar trabalhadores");
    } finally {
      setLoadingWorkers(false);
    }
  };

  const fetchActiveWorkers = async () => {
    try {
      const res = await fetch(`${API_BASE_URL}/api/workers/active`);
      if (res.ok) {
        const data = await res.json();
        setActiveWorkers(data.workers || []);
      }
    } catch (err) {
      // Silencioso - não mostrar erro se falhar
    }
  };

  const fetchWaterQuality = async () => {
    try {
      const res = await fetch(`${API_BASE_URL}/api/water-quality/current`);
      if (res.ok) {
        setWaterQuality(await res.json());
      }
    } catch (err) {
      console.error(err);
    }
  };

  const fetchWaterHistory = async () => {
    try {
      const startDate = historyDateRange.start || new Date(Date.now() - 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
      const endDate = historyDateRange.end || new Date().toISOString().split('T')[0];
      
      const res = await fetch(
        `${API_BASE_URL}/api/water-quality/history?startDate=${startDate}&endDate=${endDate}`,
        { headers: { "X-Admin-Key": ADMIN_API_KEY } }
      );
      if (res.ok) {
        setWaterHistory(await res.json());
      }
    } catch (err) {
      console.error(err);
    }
  };

  const fetchCleanings = async () => {
    try {
      const res = await fetch(`${API_BASE_URL}/api/cleanings/last`);
      if (res.ok) {
        setCleanings(await res.json());
      }
    } catch (err) {
      console.error(err);
    }
  };

  const fetchVisits = async () => {
    try {
      const startDate = new Date();
      startDate.setDate(startDate.getDate() - 30);
      const res = await fetch(
        `${API_BASE_URL}/api/visits/range?startDate=${startDate.toISOString().split('T')[0]}&endDate=${new Date().toISOString().split('T')[0]}`,
        { headers: { "X-Admin-Key": ADMIN_API_KEY } }
      );
      if (res.ok) {
        setVisits(await res.json());
      }
    } catch (err) {
      console.error(err);
    }
  };

  const fetchReports = async () => {
    try {
      const startDate = new Date();
      startDate.setDate(startDate.getDate() - 30);
      const res = await fetch(
        `${API_BASE_URL}/api/reports/range?startDate=${startDate.toISOString().split('T')[0]}&endDate=${new Date().toISOString().split('T')[0]}`,
        { headers: { "X-Admin-Key": ADMIN_API_KEY } }
      );
      if (res.ok) {
        setReports(await res.json());
      }
    } catch (err) {
      console.error(err);
    }
  };

  const fetchShiftStats = async () => {
    try {
      const res = await fetch(
        `${API_BASE_URL}/api/workers/shift-stats?startDate=${shiftDateRange.start}&endDate=${shiftDateRange.end}`,
        { headers: { "X-Admin-Key": ADMIN_API_KEY } }
      );
      if (res.ok) {
        setShiftStats(await res.json());
      }
    } catch (err) {
      console.error(err);
    }
  };

  const fetchShoppingItems = async () => {
    try {
      const url = shoppingFilter 
        ? `${API_BASE_URL}/api/shopping?category=${shoppingFilter}`
        : `${API_BASE_URL}/api/shopping`;
      const res = await fetch(url, {
        headers: { "X-Admin-Key": ADMIN_API_KEY },
      });
      if (res.ok) {
        setShoppingItems(await res.json());
      }
    } catch (err) {
      toast.error("Erro ao carregar lista de compras");
    }
  };

  useEffect(() => {
    fetchData();
    fetchWorkers();
    fetchActiveWorkers();
    fetchWaterQuality();
    fetchCleanings();
    fetchVisits();
    fetchReports();
    
    const interval = setInterval(() => {
      fetchData();
      fetchActiveWorkers();
      if (activeTab === "workers") fetchWorkers();
      if (activeTab === "water") {
        fetchWaterQuality();
        fetchWaterHistory();
      }
      if (activeTab === "cleanings") fetchCleanings();
      if (activeTab === "reports") {
        fetchVisits();
        fetchReports();
        fetchShiftStats();
      }
      if (activeTab === "shopping") {
        fetchShoppingItems();
      }
    }, 10000);
    return () => clearInterval(interval);
  }, [activeTab]);

  useEffect(() => {
    if (activeTab === "water") {
      fetchWaterHistory();
    }
    if (activeTab === "reports") {
      fetchShiftStats();
    }
    if (activeTab === "shopping") {
      fetchShoppingItems();
    }
  }, [historyDateRange, shiftDateRange, shoppingFilter, activeTab]);

  // Ações Pool
  const enter = async () => {
    try {
      const res = await fetch(`${API_BASE_URL}/api/pool/enter`, {
        method: "POST",
        headers: { "X-Admin-Key": ADMIN_API_KEY },
      });
      if (res.ok) {
        toast.success("Visitante registado");
        fetchData();
      } else {
        toast.error("Erro ao registar entrada");
      }
    } catch (err) {
      toast.error("Erro ao registar entrada");
    }
  };

  const exit = async () => {
    try {
      const res = await fetch(`${API_BASE_URL}/api/pool/exit`, {
        method: "POST",
        headers: { "X-Admin-Key": ADMIN_API_KEY },
      });
      if (res.ok) {
        toast.success("Saída registada");
        fetchData();
      } else {
        toast.error("Erro ao registar saída");
      }
    } catch (err) {
      toast.error("Erro ao registar saída");
    }
  };

  const toggleOpen = async (newState) => {
    // Se está a fechar a piscina, mostrar aviso
    if (poolStatus.isOpen && !newState) {
      const confirmed = window.confirm(
        "⚠️ ATENÇÃO: Ao fechar a piscina, todos os turnos ativos dos funcionários serão terminados automaticamente.\n\n" +
        "Tem certeza que deseja fechar a piscina?"
      );
      if (!confirmed) {
        return; // Cancela a operação
      }
    }

    try {
      const res = await fetch(`${API_BASE_URL}/api/pool/setOpenStatus?isOpen=${newState}`, {
        method: "PUT",
        headers: { "X-Admin-Key": ADMIN_API_KEY },
      });
      if (res.ok) {
        toast.success(newState ? "Piscina aberta" : "Piscina encerrada - Todos os turnos foram finalizados");
        fetchData();
        fetchActiveWorkers(); // Atualizar lista de trabalhadores ativos
      } else {
        toast.error("Erro ao alterar estado");
      }
    } catch (err) {
      toast.error("Erro ao alterar estado");
    }
  };

  const updateCapacity = async () => {
    const value = Number(customCapacity);
    if (!value || value <= 0) {
      toast.error("A capacidade tem de ser um número positivo.");
      return;
    }
    try {
      const res = await fetch(`${API_BASE_URL}/api/pool/setCapacity?value=${value}`, {
        method: "PUT",
        headers: { "X-Admin-Key": ADMIN_API_KEY },
      });
      if (res.ok) {
        toast.success("Capacidade atualizada");
        setCustomCapacity("");
        fetchData();
      } else {
        toast.error("Erro ao atualizar capacidade");
      }
    } catch (err) {
      toast.error("Erro ao atualizar capacidade");
    }
  };

  // Ações Workers
  const createWorker = async () => {
    if (!newWorker.name) {
      toast.error("Preencha o nome do trabalhador.");
      return;
    }
    try {
      const res = await fetch(`${API_BASE_URL}/api/workers`, {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-Admin-Key": ADMIN_API_KEY },
        body: JSON.stringify(newWorker),
      });
      if (res.ok) {
        toast.success("Trabalhador criado com sucesso");
        setNewWorker({ name: "", role: "nadador_salvador" });
        fetchWorkers();
      } else {
        const error = await res.json();
        toast.error(error.error || "Erro ao criar trabalhador.");
      }
    } catch (err) {
      toast.error("Erro ao criar trabalhador.");
    }
  };

  const activateWorker = async (workerId, role) => {
    try {
      const res = await fetch(`${API_BASE_URL}/api/workers/${workerId}/activate`, {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-Admin-Key": ADMIN_API_KEY },
        body: JSON.stringify({ role }),
      });
      const data = await res.json();
      if (res.ok) {
        toast.success(data.message || "Turno iniciado com sucesso");
        fetchWorkers();
      } else {
        toast.error(data.error || "Erro ao iniciar turno");
      }
    } catch (err) {
      toast.error("Erro ao iniciar turno");
    }
  };

  const deactivateWorker = async (workerId) => {
    try {
      const res = await fetch(`${API_BASE_URL}/api/workers/${workerId}/deactivate`, {
        method: "POST",
        headers: { "X-Admin-Key": ADMIN_API_KEY },
      });
      const data = await res.json();
      if (res.ok) {
        toast.success(data.message || "Turno finalizado com sucesso");
        fetchWorkers();
      } else {
        toast.error(data.error || "Erro ao finalizar turno");
      }
    } catch (err) {
      toast.error("Erro ao finalizar turno");
    }
  };

  const updateWorker = async (workerId, name, role) => {
    try {
      const res = await fetch(`${API_BASE_URL}/api/workers/${workerId}`, {
        method: "PUT",
        headers: { 
          "Content-Type": "application/json", 
          "X-Admin-Key": ADMIN_API_KEY 
        },
        body: JSON.stringify({ name, role }),
      });
      if (res.ok) {
        toast.success("Trabalhador atualizado com sucesso");
        setEditingWorker(null);
        fetchWorkers();
      } else {
        const error = await res.json();
        toast.error(error.error || "Erro ao atualizar trabalhador");
      }
    } catch (err) {
      toast.error("Erro ao atualizar trabalhador");
    }
  };

  const deleteWorker = async (workerId) => {
    if (!window.confirm("Tem certeza que deseja eliminar este trabalhador?")) {
      return;
    }
    try {
      const res = await fetch(`${API_BASE_URL}/api/workers/${workerId}`, {
        method: "DELETE",
        headers: { "X-Admin-Key": ADMIN_API_KEY },
      });
      if (res.ok) {
        toast.success("Trabalhador eliminado com sucesso");
        fetchWorkers();
      } else {
        const error = await res.json();
        toast.error(error.error || "Erro ao eliminar trabalhador");
      }
    } catch (err) {
      toast.error("Erro ao eliminar trabalhador");
    }
  };

  // Ações Water Quality
  const recordMeasurement = async () => {
    if (!newMeasurement.phLevel || !newMeasurement.temperature) {
      toast.error("Preencha pH e Temperatura.");
      return;
    }
    try {
      const res = await fetch(`${API_BASE_URL}/api/water-quality`, {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-Admin-Key": ADMIN_API_KEY },
        body: JSON.stringify({
          poolType: newMeasurement.poolType,
          phLevel: parseFloat(newMeasurement.phLevel),
          temperature: parseFloat(newMeasurement.temperature),
        }),
      });
      if (res.ok) {
        toast.success("Medição registada com sucesso");
        setNewMeasurement({ poolType: "criancas", phLevel: "", temperature: "" });
        fetchWaterQuality();
        fetchWaterHistory();
      } else {
        toast.error("Erro ao registrar medição.");
      }
    } catch (err) {
      toast.error("Erro ao registrar medição.");
    }
  };

  // Ações Cleanings
  const recordCleaning = async () => {
    try {
      const res = await fetch(`${API_BASE_URL}/api/cleanings`, {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-Admin-Key": ADMIN_API_KEY },
        body: JSON.stringify({
          cleaningType: newCleaning.cleaningType,
          notes: newCleaning.notes || null,
        }),
      });
      if (res.ok) {
        toast.success("Limpeza registada com sucesso");
        setNewCleaning({ cleaningType: "balnearios", notes: "" });
        fetchCleanings();
      } else {
        toast.error("Erro ao registrar limpeza.");
      }
    } catch (err) {
      toast.error("Erro ao registrar limpeza.");
    }
  };

  if (!poolStatus) {
    return (
      <div className="min-h-screen bg-background flex items-center justify-center">
        <div className="flex items-center gap-2 text-muted-foreground">
          <RefreshCw className="w-4 h-4 animate-spin" />
          <span>A carregar...</span>
        </div>
      </div>
    );
  }

  const roleLabels = {
    nadador_salvador: "Nadador Salvador",
    vigilante: "Vigilante",
    bar: "Bar",
    bilheteira: "Bilheteira",
  };

  // Preparar dados para gráficos
  const visitsChartData = visits.map(v => ({
    date: new Date(v.visitDate).toLocaleDateString("pt-PT", { day: "2-digit", month: "2-digit" }),
    visitantes: v.totalVisitors
  }));

  const waterChartData = waterHistory.reduce((acc, m) => {
    const date = new Date(m.measuredAt).toLocaleDateString("pt-PT", { day: "2-digit", month: "2-digit" });
    const existing = acc.find(item => item.date === date);
    if (existing) {
      if (m.poolType === "criancas") {
        existing.phCriancas = m.phLevel;
        existing.tempCriancas = m.temperature;
      } else {
        existing.phAdultos = m.phLevel;
        existing.tempAdultos = m.temperature;
      }
    } else {
      acc.push({
        date,
        phCriancas: m.poolType === "criancas" ? m.phLevel : null,
        tempCriancas: m.poolType === "criancas" ? m.temperature : null,
        phAdultos: m.poolType === "adultos" ? m.phLevel : null,
        tempAdultos: m.poolType === "adultos" ? m.temperature : null,
      });
    }
    return acc;
  }, []).slice(-30);

  const tabs = [
    { id: "dashboard", label: "Dashboard", icon: LayoutDashboard },
    { id: "workers", label: "Trabalhadores", icon: Users },
    { id: "water", label: "Qualidade Água", icon: Droplets },
    { id: "cleanings", label: "Limpezas", icon: Sparkles },
    { id: "reports", label: "Relatórios", icon: FileText },
    { id: "shopping", label: "Compras", icon: ShoppingCart },
  ];

  return (
    <div className="min-h-screen bg-background text-foreground">
      <Toaster 
        position="top-right"
        toastOptions={{
          className: "bg-card border border-border",
          style: {
            background: "hsl(var(--card))",
            color: "hsl(var(--card-foreground))",
            border: "1px solid hsl(var(--border))",
          },
        }}
      />

      <div className="border-b border-border">
        <div className="container mx-auto px-2 sm:px-4 py-3 sm:py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
          <h1 className="text-xl sm:text-2xl font-bold">Painel Administrativo</h1>
          <Button
            variant="ghost"
            size="sm"
            onClick={() => {
              localStorage.removeItem("pool_admin_auth");
              window.location.reload();
            }}
          >
            <LogOut className="w-4 h-4 sm:mr-2" />
            <span className="hidden sm:inline">Logout</span>
          </Button>
        </div>

        {/* Tabs */}
        <div className="container mx-auto px-2 sm:px-4 flex gap-1 border-t border-border overflow-x-auto">
          {tabs.map((tab) => {
            const Icon = tab.icon;
            return (
              <button
                key={tab.id}
                onClick={() => setActiveTab(tab.id)}
                className={`px-2 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm font-medium flex items-center gap-1 sm:gap-2 border-b-2 transition-colors whitespace-nowrap ${
                  activeTab === tab.id
                    ? "border-primary text-primary"
                    : "border-transparent text-muted-foreground hover:text-foreground"
                }`}
              >
                <Icon className="w-4 h-4" />
                {tab.label}
              </button>
            );
          })}
        </div>
      </div>

      <div className="container mx-auto px-2 sm:px-4 py-4 sm:py-8 space-y-6">
        {/* Dashboard Tab */}
        {activeTab === "dashboard" && (
          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            <Card>
              <CardHeader>
                <CardTitle className="text-sm font-medium flex items-center gap-2">
                  <Power className="w-4 h-4" />
                  Estado
                </CardTitle>
              </CardHeader>
              <CardContent>
                <div className="flex items-center justify-between gap-4">
                  <div className="flex flex-col gap-1">
                    <Badge variant={poolStatus.isOpen ? "default" : "destructive"} className="text-base w-fit">
                      {poolStatus.isOpen ? "Aberta" : "Encerrada"}
                    </Badge>
                    {poolStatus.isOpen && (
                      <p className="text-xs text-muted-foreground">
                        Ao fechar, todos os turnos serão finalizados
                      </p>
                    )}
                  </div>
                  <div className="flex items-center gap-3">
                    <span className="text-sm text-muted-foreground hidden sm:inline">
                      {poolStatus.isOpen ? "Fechar" : "Abrir"}
                    </span>
                    <Switch
                      checked={poolStatus.isOpen}
                      onCheckedChange={toggleOpen}
                    />
                  </div>
                </div>
              </CardContent>
            </Card>

            <Card>
              <CardHeader>
                <CardTitle className="text-sm font-medium">Lotação Atual</CardTitle>
              </CardHeader>
              <CardContent>
                <div className="text-2xl sm:text-3xl font-bold mb-4">
                  {poolStatus.currentCount} / {poolStatus.maxCapacity}
                </div>
                <div className="flex gap-2">
                  <Button
                    onClick={enter}
                    disabled={!poolStatus.isOpen || poolStatus.currentCount >= poolStatus.maxCapacity}
                    size="sm"
                    variant="default"
                    className="flex-1"
                  >
                    <Plus className="w-4 h-4 mr-1" />
                    Entrou
                  </Button>
                  <Button
                    onClick={exit}
                    disabled={poolStatus.currentCount === 0}
                    size="sm"
                    variant="destructive"
                    className="flex-1"
                  >
                    <Minus className="w-4 h-4 mr-1" />
                    Saiu
                  </Button>
                </div>
              </CardContent>
            </Card>

            <Card>
              <CardHeader>
                <CardTitle className="text-sm font-medium flex items-center gap-2">
                  <Thermometer className="w-4 h-4" />
                  Meteorologia
                </CardTitle>
              </CardHeader>
              <CardContent>
                {weather ? (
                  <>
                    <div className="text-2xl sm:text-3xl font-bold">{Math.round(weather.temperatureC)}°C</div>
                    <p className="text-sm text-muted-foreground mt-1">{weather.description}</p>
                    <p className="text-xs text-muted-foreground mt-1">Vento: {weather.windSpeedKmh.toFixed(1)} km/h</p>
                  </>
                ) : (
                  <p className="text-sm text-muted-foreground">Sem dados</p>
                )}
              </CardContent>
            </Card>

            <Card className="md:col-span-3">
              <CardHeader>
                <CardTitle className="text-sm font-medium flex items-center gap-2">
                  <Users className="w-4 h-4" />
                  Trabalhadores Ativos no Turno
                </CardTitle>
              </CardHeader>
              <CardContent>
                {activeWorkers.length > 0 ? (
                  <div className="space-y-2">
                    {activeWorkers.map((worker) => (
                      <div key={worker.workerId} className="flex items-center justify-between p-2 rounded-lg bg-muted/50">
                        <div className="flex-1">
                          <div className="font-medium">{worker.name}</div>
                          <div className="text-sm text-muted-foreground">
                            {roleLabels[worker.role] || worker.role}
                            {worker.shiftType && (
                              <span className="ml-2">
                                • {worker.shiftType === 'manha' ? 'Manhã' : 'Tarde'}
                              </span>
                            )}
                          </div>
                        </div>
                        <div className="text-xs text-muted-foreground">
                          {worker.startTime ? new Date(worker.startTime).toLocaleTimeString('pt-PT', { hour: '2-digit', minute: '2-digit' }) : ''}
                        </div>
                      </div>
                    ))}
                  </div>
                ) : (
                  <p className="text-sm text-muted-foreground">Nenhum trabalhador ativo no momento</p>
                )}
              </CardContent>
            </Card>

            <Card className="md:col-span-3">
              <CardHeader>
                <CardTitle className="text-sm font-medium flex items-center gap-2">
                  <Settings className="w-4 h-4" />
                  Alterar Capacidade
                </CardTitle>
              </CardHeader>
              <CardContent>
                <div className="flex gap-2">
                  <Input
                    value={customCapacity}
                    onChange={(e) => setCustomCapacity(e.target.value)}
                    type="number"
                    placeholder="Nova capacidade..."
                    className="max-w-xs"
                  />
                  <Button onClick={updateCapacity}>Atualizar</Button>
                </div>
              </CardContent>
            </Card>
          </div>
        )}

        {/* Workers Tab */}
        {activeTab === "workers" && (
          <div className="space-y-6">
            <Card>
              <CardHeader>
                <CardTitle>Adicionar Trabalhador</CardTitle>
                <CardDescription>O ID será gerado automaticamente</CardDescription>
              </CardHeader>
              <CardContent>
                <div className="grid grid-cols-1 md:grid-cols-3 gap-3">
                  <Input
                    value={newWorker.name}
                    onChange={(e) => setNewWorker({ ...newWorker, name: e.target.value })}
                    placeholder="Nome"
                  />
                  <Select
                    value={newWorker.role}
                    onChange={(e) => setNewWorker({ ...newWorker, role: e.target.value })}
                  >
                    <option value="nadador_salvador">Nadador Salvador</option>
                    <option value="vigilante">Vigilante</option>
                    <option value="bar">Bar</option>
                    <option value="bilheteira">Bilheteira</option>
                  </Select>
                  <Button onClick={createWorker} disabled={loadingWorkers}>
                    <Plus className="w-4 h-4 mr-2" />
                    Adicionar
                  </Button>
                </div>
              </CardContent>
            </Card>

            <Card>
              <CardHeader>
                <CardTitle>Lista de Trabalhadores</CardTitle>
                <CardDescription>
                  {workerRoleFilter 
                    ? `Filtrado por: ${roleLabels[workerRoleFilter] || workerRoleFilter} (${workers.filter(w => !workerRoleFilter || w.role === workerRoleFilter).length} trabalhadores)`
                    : `Total: ${workers.length} trabalhadores`
                  }
                </CardDescription>
              </CardHeader>
              <CardContent>
                <div className="mb-4 flex flex-col sm:flex-row gap-3">
                  <Select
                    value={workerRoleFilter}
                    onChange={(e) => setWorkerRoleFilter(e.target.value)}
                    className="max-w-xs"
                  >
                    <option value="">Todos os cargos</option>
                    <option value="nadador_salvador">Nadador Salvador</option>
                    <option value="vigilante">Vigilante</option>
                    <option value="bar">Bar</option>
                    <option value="bilheteira">Bilheteira</option>
                  </Select>
                  <Button onClick={fetchWorkers} variant="outline" size="sm">
                    <RefreshCw className="w-4 h-4 mr-2" />
                    Atualizar
                  </Button>
                </div>
                <div className="overflow-x-auto">
                  <table className="w-full text-sm">
                    <thead>
                      <tr className="border-b border-border">
                        <th className="text-left p-2">ID</th>
                        <th className="text-left p-2">Nome</th>
                        <th className="text-left p-2">Cargo</th>
                        <th className="text-left p-2">Estado</th>
                        <th className="text-left p-2">Turno</th>
                        <th className="text-left p-2">Ações</th>
                      </tr>
                    </thead>
                    <tbody>
                      {workers
                        .filter(worker => !workerRoleFilter || worker.role === workerRoleFilter)
                        .map((worker) => (
                        <tr key={worker.id} className="border-b border-border/50">
                          <td className="p-2 font-mono text-xs">{worker.workerId}</td>
                          <td className="p-2">{worker.name}</td>
                          <td className="p-2">{roleLabels[worker.role] || worker.role}</td>
                          <td className="p-2">
                            <Badge variant={worker.isActive ? "default" : "secondary"}>
                              {worker.isActive ? "Ativo" : "Inativo"}
                            </Badge>
                          </td>
                          <td className="p-2">
                            {worker.onShift ? (
                              <Badge variant="default" className="bg-emerald-600">
                                <CheckCircle2 className="w-3 h-3 mr-1" />
                                Em Turno
                              </Badge>
                            ) : (
                              <Badge variant="outline">Sem Turno</Badge>
                            )}
                          </td>
                          <td className="p-2">
                            <div className="flex flex-wrap gap-2">
                              <Button
                                onClick={() => activateWorker(worker.workerId, worker.role)}
                                disabled={!poolStatus?.isOpen || worker.onShift}
                                size="sm"
                                variant="default"
                                className="text-xs"
                              >
                                <Clock className="w-3 h-3 mr-1" />
                                <span className="hidden sm:inline">Iniciar</span>
                              </Button>
                              <Button
                                onClick={() => deactivateWorker(worker.workerId)}
                                disabled={!worker.onShift}
                                size="sm"
                                variant="outline"
                                className="text-xs"
                              >
                                <XCircle className="w-3 h-3 mr-1" />
                                <span className="hidden sm:inline">Finalizar</span>
                              </Button>
                              <Button
                                onClick={() => setEditingWorker({ ...worker })}
                                size="sm"
                                variant="ghost"
                                className="text-xs"
                              >
                                <Edit className="w-3 h-3 mr-1" />
                                <span className="hidden sm:inline">Editar</span>
                              </Button>
                              <Button
                                onClick={() => deleteWorker(worker.workerId)}
                                size="sm"
                                variant="ghost"
                                className="text-xs text-destructive hover:text-destructive"
                              >
                                <Trash2 className="w-3 h-3 mr-1" />
                                <span className="hidden sm:inline">Eliminar</span>
                              </Button>
                            </div>
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              </CardContent>
            </Card>

            {/* Modal de Edição de Trabalhador */}
            {editingWorker && (
              <Card className="border-primary">
                <CardHeader>
                  <CardTitle>Editar Trabalhador</CardTitle>
                  <CardDescription>ID: {editingWorker.workerId} (não editável)</CardDescription>
                </CardHeader>
                <CardContent>
                  <div className="space-y-3">
                    <div>
                      <label className="text-sm font-medium mb-1 block">Nome</label>
                      <Input
                        value={editingWorker.name}
                        onChange={(e) => setEditingWorker({ ...editingWorker, name: e.target.value })}
                        placeholder="Nome do trabalhador"
                      />
                    </div>
                    <div>
                      <label className="text-sm font-medium mb-1 block">Cargo</label>
                      <Select
                        value={editingWorker.role}
                        onChange={(e) => setEditingWorker({ ...editingWorker, role: e.target.value })}
                      >
                        <option value="nadador_salvador">Nadador Salvador</option>
                        <option value="vigilante">Vigilante</option>
                        <option value="bar">Bar</option>
                        <option value="bilheteira">Bilheteira</option>
                      </Select>
                    </div>
                    <div className="flex gap-2">
                      <Button
                        onClick={() => updateWorker(editingWorker.workerId, editingWorker.name, editingWorker.role)}
                      >
                        Guardar
                      </Button>
                      <Button
                        variant="outline"
                        onClick={() => setEditingWorker(null)}
                      >
                        Cancelar
                      </Button>
                    </div>
                  </div>
                </CardContent>
              </Card>
            )}
          </div>
        )}

        {/* Water Quality Tab */}
        {activeTab === "water" && (
          <div className="space-y-6">
            <Card>
              <CardHeader>
                <CardTitle>Registar Medição</CardTitle>
              </CardHeader>
              <CardContent>
                <div className="grid grid-cols-1 md:grid-cols-4 gap-3">
                  <Select
                    value={newMeasurement.poolType}
                    onChange={(e) => setNewMeasurement({ ...newMeasurement, poolType: e.target.value })}
                  >
                    <option value="criancas">Piscina Crianças</option>
                    <option value="adultos">Piscina Adultos</option>
                  </Select>
                  <Input
                    type="number"
                    step="0.1"
                    value={newMeasurement.phLevel}
                    onChange={(e) => setNewMeasurement({ ...newMeasurement, phLevel: e.target.value })}
                    placeholder="pH (ex: 7.2)"
                  />
                  <Input
                    type="number"
                    step="0.1"
                    value={newMeasurement.temperature}
                    onChange={(e) => setNewMeasurement({ ...newMeasurement, temperature: e.target.value })}
                    placeholder="Temperatura °C"
                  />
                  <Button onClick={recordMeasurement}>
                    <Droplets className="w-4 h-4 mr-2" />
                    Registrar
                  </Button>
                </div>
              </CardContent>
            </Card>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
              <Card>
                <CardHeader>
                  <CardTitle>Piscina Crianças</CardTitle>
                </CardHeader>
                <CardContent>
                  {waterQuality.criancas ? (
                    <div className="space-y-3">
                      <div className="flex items-center gap-4">
                        <div>
                          <p className="text-xs text-muted-foreground">pH</p>
                          <p className="text-2xl font-bold">{waterQuality.criancas.phLevel.toFixed(1)}</p>
                        </div>
                        <div>
                          <p className="text-xs text-muted-foreground">Temperatura</p>
                          <p className="text-2xl font-bold">{waterQuality.criancas.temperature.toFixed(1)}°C</p>
                        </div>
                      </div>
                      {waterQuality.criancas.measuredAt && (
                        <p className="text-xs text-muted-foreground">
                          <Clock className="w-3 h-3 inline mr-1" />
                          {new Date(waterQuality.criancas.measuredAt).toLocaleString("pt-PT")}
                        </p>
                      )}
                    </div>
                  ) : (
                    <p className="text-muted-foreground">Sem medições</p>
                  )}
                </CardContent>
              </Card>

              <Card>
                <CardHeader>
                  <CardTitle>Piscina Adultos</CardTitle>
                </CardHeader>
                <CardContent>
                  {waterQuality.adultos ? (
                    <div className="space-y-3">
                      <div className="flex items-center gap-4">
                        <div>
                          <p className="text-xs text-muted-foreground">pH</p>
                          <p className="text-2xl font-bold">{waterQuality.adultos.phLevel.toFixed(1)}</p>
                        </div>
                        <div>
                          <p className="text-xs text-muted-foreground">Temperatura</p>
                          <p className="text-2xl font-bold">{waterQuality.adultos.temperature.toFixed(1)}°C</p>
                        </div>
                      </div>
                      {waterQuality.adultos.measuredAt && (
                        <p className="text-xs text-muted-foreground">
                          <Clock className="w-3 h-3 inline mr-1" />
                          {new Date(waterQuality.adultos.measuredAt).toLocaleString("pt-PT")}
                        </p>
                      )}
                    </div>
                  ) : (
                    <p className="text-muted-foreground">Sem medições</p>
                  )}
                </CardContent>
              </Card>
            </div>

            <Card>
              <CardHeader>
                <CardTitle>Histórico de Qualidade da Água</CardTitle>
                <CardDescription>
                  <div className="flex gap-2 mt-2">
                    <Input
                      type="date"
                      value={historyDateRange.start}
                      onChange={(e) => setHistoryDateRange({ ...historyDateRange, start: e.target.value })}
                      className="max-w-xs"
                    />
                    <Input
                      type="date"
                      value={historyDateRange.end}
                      onChange={(e) => setHistoryDateRange({ ...historyDateRange, end: e.target.value })}
                      className="max-w-xs"
                    />
                  </div>
                </CardDescription>
              </CardHeader>
              <CardContent>
                {waterChartData.length > 0 ? (
                  <div className="space-y-6">
                    <div>
                      <h3 className="text-sm font-medium mb-4">pH por Data</h3>
                      <ResponsiveContainer width="100%" height={300}>
                        <LineChart data={waterChartData}>
                          <CartesianGrid strokeDasharray="3 3" />
                          <XAxis dataKey="date" />
                          <YAxis />
                          <Tooltip />
                          <Legend />
                          <Line type="monotone" dataKey="phCriancas" stroke="#3b82f6" name="pH Crianças" />
                          <Line type="monotone" dataKey="phAdultos" stroke="#ef4444" name="pH Adultos" />
                        </LineChart>
                      </ResponsiveContainer>
                    </div>
                    <div>
                      <h3 className="text-sm font-medium mb-4">Temperatura por Data</h3>
                      <ResponsiveContainer width="100%" height={300}>
                        <LineChart data={waterChartData}>
                          <CartesianGrid strokeDasharray="3 3" />
                          <XAxis dataKey="date" />
                          <YAxis />
                          <Tooltip />
                          <Legend />
                          <Line type="monotone" dataKey="tempCriancas" stroke="#3b82f6" name="Temp. Crianças" />
                          <Line type="monotone" dataKey="tempAdultos" stroke="#ef4444" name="Temp. Adultos" />
                        </LineChart>
                      </ResponsiveContainer>
                    </div>
                  </div>
                ) : (
                  <p className="text-muted-foreground">Sem dados para o período selecionado</p>
                )}
              </CardContent>
            </Card>
          </div>
        )}

        {/* Cleanings Tab */}
        {activeTab === "cleanings" && (
          <div className="space-y-6">
            <Card>
              <CardHeader>
                <CardTitle>Registar Limpeza</CardTitle>
              </CardHeader>
              <CardContent>
                <div className="grid grid-cols-1 md:grid-cols-3 gap-3">
                  <Select
                    value={newCleaning.cleaningType}
                    onChange={(e) => setNewCleaning({ ...newCleaning, cleaningType: e.target.value })}
                  >
                    <option value="balnearios">Balneários</option>
                    <option value="wc">WC</option>
                  </Select>
                  <Input
                    value={newCleaning.notes}
                    onChange={(e) => setNewCleaning({ ...newCleaning, notes: e.target.value })}
                    placeholder="Notas (opcional)"
                  />
                  <Button onClick={recordCleaning}>
                    <Sparkles className="w-4 h-4 mr-2" />
                    Registrar
                  </Button>
                </div>
              </CardContent>
            </Card>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
              <Card>
                <CardHeader>
                  <CardTitle>Última Limpeza - Balneários</CardTitle>
                </CardHeader>
                <CardContent>
                  {cleanings?.balnearios ? (
                    <div>
                      <p className="text-xl font-semibold">
                        {new Date(cleanings.balnearios.cleanedAt).toLocaleString("pt-PT")}
                      </p>
                      {cleanings.balnearios.notes && (
                        <p className="text-sm text-muted-foreground mt-2">{cleanings.balnearios.notes}</p>
                      )}
                    </div>
                  ) : (
                    <p className="text-muted-foreground">Sem registos</p>
                  )}
                </CardContent>
              </Card>

              <Card>
                <CardHeader>
                  <CardTitle>Última Limpeza - WC</CardTitle>
                </CardHeader>
                <CardContent>
                  {cleanings?.wc ? (
                    <div>
                      <p className="text-xl font-semibold">
                        {new Date(cleanings.wc.cleanedAt).toLocaleString("pt-PT")}
                      </p>
                      {cleanings.wc.notes && (
                        <p className="text-sm text-muted-foreground mt-2">{cleanings.wc.notes}</p>
                      )}
                    </div>
                  ) : (
                    <p className="text-muted-foreground">Sem registos</p>
                  )}
                </CardContent>
              </Card>
            </div>
          </div>
        )}

        {/* Reports Tab */}
        {activeTab === "reports" && (
          <div className="space-y-6">
            <Card>
              <CardHeader>
                <CardTitle>Visitantes (Últimos 30 dias)</CardTitle>
              </CardHeader>
              <CardContent>
                {visitsChartData.length > 0 ? (
                  <ResponsiveContainer width="100%" height={300}>
                    <BarChart data={visitsChartData}>
                      <CartesianGrid strokeDasharray="3 3" />
                      <XAxis dataKey="date" />
                      <YAxis />
                      <Tooltip />
                      <Legend />
                      <Bar dataKey="visitantes" fill="#3b82f6" name="Visitantes" />
                    </BarChart>
                  </ResponsiveContainer>
                ) : (
                  <p className="text-muted-foreground">Sem dados</p>
                )}
              </CardContent>
            </Card>

            <Card>
              <CardHeader>
                <CardTitle>Relatórios Diários</CardTitle>
              </CardHeader>
              <CardContent>
                <div className="space-y-4">
                  {reports.slice(0, 10).map((report) => (
                    <div key={report.id} className="p-4 border rounded-lg">
                      <div className="flex justify-between items-start">
                        <div>
                          <p className="font-semibold">
                            {new Date(report.reportDate).toLocaleDateString("pt-PT")}
                          </p>
                          <p className="text-sm text-muted-foreground">
                            Visitantes: {report.totalVisitors} | Máx. Ocupação: {report.maxOccupancy}
                          </p>
                          <p className="text-xs text-muted-foreground mt-1">
                            Fechamento: {new Date(report.closingTime).toLocaleString("pt-PT")}
                          </p>
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
              </CardContent>
            </Card>

            <Card>
              <CardHeader>
                <CardTitle>Contagem de Turnos</CardTitle>
                <CardDescription>Estatísticas de turnos por trabalhador</CardDescription>
              </CardHeader>
              <CardContent>
                <div className="mb-4 flex flex-col sm:flex-row gap-3">
                  <Input
                    type="date"
                    value={shiftDateRange.start}
                    onChange={(e) => setShiftDateRange({ ...shiftDateRange, start: e.target.value })}
                    className="max-w-xs"
                  />
                  <Input
                    type="date"
                    value={shiftDateRange.end}
                    onChange={(e) => setShiftDateRange({ ...shiftDateRange, end: e.target.value })}
                    className="max-w-xs"
                  />
                  <Button onClick={fetchShiftStats} size="sm">
                    <RefreshCw className="w-4 h-4 mr-2" />
                    Atualizar
                  </Button>
                </div>
                
                {shiftStats.length > 0 ? (
                  <>
                    <div className="mb-6">
                      <ResponsiveContainer width="100%" height={300}>
                        <BarChart data={shiftStats}>
                          <CartesianGrid strokeDasharray="3 3" />
                          <XAxis dataKey="name" />
                          <YAxis />
                          <Tooltip />
                          <Legend />
                          <Bar dataKey="manha" fill="#3b82f6" name="Manhã" />
                          <Bar dataKey="tarde" fill="#10b981" name="Tarde" />
                        </BarChart>
                      </ResponsiveContainer>
                    </div>
                    <div className="overflow-x-auto">
                      <table className="w-full text-sm">
                        <thead>
                          <tr className="border-b border-border">
                            <th className="text-left p-2">Trabalhador</th>
                            <th className="text-left p-2">Cargo</th>
                            <th className="text-center p-2">Manhã</th>
                            <th className="text-center p-2">Tarde</th>
                            <th className="text-center p-2">Total</th>
                          </tr>
                        </thead>
                        <tbody>
                          {shiftStats.map((stat) => (
                            <tr key={stat.workerId} className="border-b border-border/50">
                              <td className="p-2 font-medium">{stat.name}</td>
                              <td className="p-2">{roleLabels[stat.role] || stat.role}</td>
                              <td className="p-2 text-center">{stat.manha || 0}</td>
                              <td className="p-2 text-center">{stat.tarde || 0}</td>
                              <td className="p-2 text-center font-semibold">{stat.total || 0}</td>
                            </tr>
                          ))}
                        </tbody>
                      </table>
                    </div>
                  </>
                ) : (
                  <p className="text-muted-foreground">Sem dados de turnos para o período selecionado</p>
                )}
              </CardContent>
            </Card>
          </div>
        )}

        {/* Shopping Tab */}
        {activeTab === "shopping" && (
          <div className="space-y-6">
            <Card>
              <CardHeader>
                <CardTitle>Adicionar Item à Lista</CardTitle>
              </CardHeader>
              <CardContent>
                <div className="grid grid-cols-1 md:grid-cols-3 gap-3">
                  <Input
                    value={newShoppingItem.name}
                    onChange={(e) => setNewShoppingItem({ ...newShoppingItem, name: e.target.value })}
                    placeholder="Nome do produto"
                  />
                  <Select
                    value={newShoppingItem.category}
                    onChange={(e) => setNewShoppingItem({ ...newShoppingItem, category: e.target.value })}
                  >
                    <option value="bar">Bar</option>
                    <option value="limpeza">Limpeza</option>
                    <option value="qualidade">Qualidade</option>
                  </Select>
                  <Button 
                    onClick={async () => {
                      if (!newShoppingItem.name.trim()) {
                        toast.error("Preencha o nome do produto");
                        return;
                      }
                      try {
                        const res = await fetch(`${API_BASE_URL}/api/shopping`, {
                          method: "POST",
                          headers: { 
                            "Content-Type": "application/json", 
                            "X-Admin-Key": ADMIN_API_KEY 
                          },
                          body: JSON.stringify(newShoppingItem),
                        });
                        if (res.ok) {
                          toast.success("Item adicionado com sucesso");
                          setNewShoppingItem({ name: "", category: "bar" });
                          fetchShoppingItems();
                        } else {
                          toast.error("Erro ao adicionar item");
                        }
                      } catch (err) {
                        toast.error("Erro ao adicionar item");
                      }
                    }}
                  >
                    <Plus className="w-4 h-4 mr-2" />
                    Adicionar
                  </Button>
                </div>
              </CardContent>
            </Card>

            <Card>
              <CardHeader>
                <CardTitle>Lista de Compras</CardTitle>
                <CardDescription>Gerencie os produtos que precisam ser comprados</CardDescription>
              </CardHeader>
              <CardContent>
                <div className="mb-4 flex flex-col sm:flex-row gap-3">
                  <Select
                    value={shoppingFilter}
                    onChange={(e) => setShoppingFilter(e.target.value)}
                    className="max-w-xs"
                  >
                    <option value="">Todas as categorias</option>
                    <option value="bar">Bar</option>
                    <option value="limpeza">Limpeza</option>
                    <option value="qualidade">Qualidade</option>
                  </Select>
                  <Button onClick={fetchShoppingItems} variant="outline" size="sm">
                    <RefreshCw className="w-4 h-4 mr-2" />
                    Atualizar
                  </Button>
                </div>
                
                {shoppingItems.length > 0 ? (
                  <div className="overflow-x-auto">
                    <table className="w-full text-sm">
                      <thead>
                        <tr className="border-b border-border">
                          <th className="text-left p-2">Nome</th>
                          <th className="text-left p-2">Categoria</th>
                          <th className="text-left p-2">Data</th>
                          <th className="text-right p-2">Ações</th>
                        </tr>
                      </thead>
                      <tbody>
                        {shoppingItems.map((item) => (
                          <tr key={item.id} className="border-b border-border/50">
                            <td className="p-2 font-medium">{item.name}</td>
                            <td className="p-2">
                              <Badge variant="outline">
                                {item.category === 'bar' ? 'Bar' : 
                                 item.category === 'limpeza' ? 'Limpeza' : 'Qualidade'}
                              </Badge>
                            </td>
                            <td className="p-2 text-muted-foreground text-xs">
                              {new Date(item.createdAt).toLocaleDateString("pt-PT")}
                            </td>
                            <td className="p-2">
                              <div className="flex justify-end gap-2">
                                <Button
                                  variant="ghost"
                                  size="sm"
                                  onClick={() => setEditingItem(item)}
                                >
                                  <Edit className="w-4 h-4" />
                                </Button>
                                <Button
                                  variant="ghost"
                                  size="sm"
                                  onClick={async () => {
                                    if (confirm("Tem certeza que deseja eliminar este item?")) {
                                      try {
                                        const res = await fetch(`${API_BASE_URL}/api/shopping/${item.id}`, {
                                          method: "DELETE",
                                          headers: { "X-Admin-Key": ADMIN_API_KEY },
                                        });
                                        if (res.ok) {
                                          toast.success("Item eliminado com sucesso");
                                          fetchShoppingItems();
                                        } else {
                                          toast.error("Erro ao eliminar item");
                                        }
                                      } catch (err) {
                                        toast.error("Erro ao eliminar item");
                                      }
                                    }
                                  }}
                                >
                                  <Trash2 className="w-4 h-4 text-destructive" />
                                </Button>
                              </div>
                            </td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                ) : (
                  <p className="text-muted-foreground">Nenhum item na lista</p>
                )}
              </CardContent>
            </Card>

            {/* Modal de Edição */}
            {editingItem && (
              <Card className="border-primary">
                <CardHeader>
                  <CardTitle>Editar Item</CardTitle>
                </CardHeader>
                <CardContent>
                  <div className="space-y-3">
                    <Input
                      value={editingItem.name}
                      onChange={(e) => setEditingItem({ ...editingItem, name: e.target.value })}
                      placeholder="Nome do produto"
                    />
                    <Select
                      value={editingItem.category}
                      onChange={(e) => setEditingItem({ ...editingItem, category: e.target.value })}
                    >
                      <option value="bar">Bar</option>
                      <option value="limpeza">Limpeza</option>
                      <option value="qualidade">Qualidade</option>
                    </Select>
                    <div className="flex gap-2">
                      <Button
                        onClick={async () => {
                          try {
                            const res = await fetch(`${API_BASE_URL}/api/shopping/${editingItem.id}`, {
                              method: "PUT",
                              headers: { 
                                "Content-Type": "application/json", 
                                "X-Admin-Key": ADMIN_API_KEY 
                              },
                              body: JSON.stringify({
                                name: editingItem.name,
                                category: editingItem.category,
                              }),
                            });
                            if (res.ok) {
                              toast.success("Item atualizado com sucesso");
                              setEditingItem(null);
                              fetchShoppingItems();
                            } else {
                              toast.error("Erro ao atualizar item");
                            }
                          } catch (err) {
                            toast.error("Erro ao atualizar item");
                          }
                        }}
                      >
                        Guardar
                      </Button>
                      <Button
                        variant="outline"
                        onClick={() => setEditingItem(null)}
                      >
                        Cancelar
                      </Button>
                    </div>
                  </div>
                </CardContent>
              </Card>
            )}
          </div>
        )}
      </div>

      {/* Footer com créditos */}
      <footer className="border-t border-border bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60 mt-auto">
        <div className="container mx-auto px-4 py-3">
          <div className="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-muted-foreground">
            <p>© {new Date().getFullYear()} PoolTracker - Painel Administrativo</p>
            <p>
              Desenvolvido por{" "}
              <a
                href="https://github.com/ricardoguimaraes2021"
                target="_blank"
                rel="noopener noreferrer"
                className="text-primary hover:underline"
              >
                @ricardoguimaraes2021
              </a>
            </p>
          </div>
        </div>
      </footer>
    </div>
  );
}
