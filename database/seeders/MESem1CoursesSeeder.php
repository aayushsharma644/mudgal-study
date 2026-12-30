<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\SyllabusTopic;
use App\Models\User;
use Illuminate\Database\Seeder;

/* START: MESem1CoursesSeeder - Seeds 4 Paid-Batch-Style M.E. First Semester Courses (CSME 101A–104A) from uploaded Syllabus & 2026 PYQ PDFs */
class MESem1CoursesSeeder extends Seeder
{
    public function run(): void
    {
        $instructor = User::firstOrCreate(
            ['email' => 'faculty@mudgal-study.local'],
            [
                'name' => 'Mudgal Faculty',
                'password' => bcrypt(str()->random(32)),
                'is_teacher' => true,
                'email_verified_at' => now(),
            ]
        );

        $coursesData = [
            /* ==================== CSME 101A ==================== */
            [
                'title' => 'CSME 101A — Advanced Operating Systems (M.E. Sem 1)',
                'description' => '3L, 2T | 3 Hours, 100 Marks (Attempt any 5 of 7). Complete paid-batch-style course covering Microkernel/Monolithic/SPIN/seL4, Multi-Processor Cache Coherence, Distributed Systems, Virtualization/OpenStack, and HDFS/MapReduce — mapped with 2026 PYQ questions.',
                'goal_type' => 'university_exam',
                'level' => 'Advanced',
                'price_inr' => 0,
                'exam_pattern_summary' => [
                    'study_strategy' => 'Attempt any 5 of 7 questions (100 Marks, 3 Hours). Units 1, 2, and 3 alone cover 75%+ of the 2026 paper. Draw neat architecture diagrams for Microkernel, Shared Memory, Distributed Systems, and Hypervisors to score full 10-mark answers.',
                    'weightage_breakdown' => [
                        ['unit' => 'Unit 1: Modern OS & Kernel Designs', 'percentage' => 25, 'notes' => '2026 PYQ: Q1(a), Q1(b), Q2(a), Q6(a), Q7(b) SPIN Kernel'],
                        ['unit' => 'Unit 2: Multi-Processor & Cache Coherence', 'percentage' => 20, 'notes' => '2026 PYQ: Q2(b), Q3(a), Q7(d) Memory Consistency'],
                        ['unit' => 'Unit 3: Network & Distributed Systems', 'percentage' => 30, 'notes' => '2026 PYQ: Q3(b), Q4(a), Q4(b), Q6(b), Q7(a) RPC, Q7(f) Vector Clocks'],
                        ['unit' => 'Unit 4: Virtualization & Cloud (OpenStack)', 'percentage' => 15, 'notes' => '2026 PYQ: Q5(a) Bare Metal vs Hosted, Q5(b) Cloud'],
                        ['unit' => 'Unit 5: Large Scale Systems & Big Data', 'percentage' => 10, 'notes' => '2026 PYQ: Q7(c) DQ Principle, Q7(e) HDFS'],
                    ],
                ],
                'lessons' => [
                    [
                        'Module 1: Modern OS & Kernel Designs',
                        'Objectives & Responsibilities of Modern OS',
                        'https://www.youtube.com/watch?v=OrM7nZcxXZU',
                        20,
                        'high',
                        "### Exam Focus (2026 PYQ — Q1a, 10 Marks)\n**Question:** *Justify the statement \"A modern operating system is much more than just a resource manager\".*\n\n### Core Concept (Hinglish + English)\nClassic OS sirf CPU, memory aur I/O manage karta tha. **Modern OS** usse kahin aage jaakar **Virtual Machine / Extended Machine**, **Security & Protection Enforcer**, **Distributed Coordinator**, aur **Power/Cloud Orchestrator** ka kaam karta hai.\n\n- **Extended Machine:** Hardware complexity chhupa kar clean APIs deta hai (system calls, files, sockets).\n- **Resource Manager:** Time-multiplexing (CPU scheduling) & space-multiplexing (RAM/disk allocation).\n- **Protection & Security:** User/Kernel mode isolation, capabilities, sandboxing.\n- **Scalability & Reliability:** Multi-core support, fault isolation, live updates.\n\n### Standard Textbook\n*Silberschatz, Galvin & Gagne — Operating System Concepts, Ch. 1–2.*\n\n### 10-Mark Answer Blueprint\n1. Start with the classic resource manager definition (2 marks).\n2. Explain 5 modern roles with concrete examples (Linux containers, virtualization, IPC, security) (6 marks).\n3. Conclude with a neat layered diagram (2 marks).",
                        "graph LR\n  A[\"Modern OS\"] --> B[\"Resource Manager\"]\n  A --> C[\"Extended Machine\"]\n  A --> D[\"Security & Protection\"]\n  A --> E[\"Virtualization & Cloud\"]\n  A --> F[\"Fault Isolation\"]",
                    ],
                    [
                        'Module 1: Modern OS & Kernel Designs',
                        'Microkernel vs Monolithic Kernel Architecture',
                        'https://www.youtube.com/watch?v=vBURTt97EkA',
                        25,
                        'high',
                        "### Exam Focus (2026 PYQ — Q1b, 10 Marks)\n**Question:** *Discuss the advantages and disadvantages of Microkernel design with respect to Monolithic design.*\n\n### Side-by-Side Comparison\n| Feature | Monolithic Kernel | Microkernel |\n| --- | --- | --- |\n| Services location | All in Kernel Space (FS, drivers, IPC) | Minimal kernel (IPC, scheduling); rest in User Space |\n| Performance | Faster (direct function calls) | Slower (IPC & context-switch overhead) |\n| Reliability | One driver crash crashes OS | Fault isolated in user-space server |\n| Extensibility | Hard to modify/maintain | Easy to add/replace services |\n| Examples | Linux, Unix | Mach, QNX, seL4 |\n\n### Standard Textbook\n*Tanenbaum — Modern Operating Systems, Ch. 1.*\n\n### Key Exam Tip\nAlways draw both **Kernel Space vs User Space** block diagrams side-by-side.",
                        "graph TD\n  subgraph Monolithic\n    M1[\"User Apps\"] --> M2[\"Kernel: IPC + FS + Drivers + VM\"]\n  end\n  subgraph Microkernel\n    K1[\"User Apps + FS Server + Driver Server\"] --> K2[\"Tiny Kernel: IPC + Scheduling\"]\n  end",
                    ],
                    [
                        'Module 1: Modern OS & Kernel Designs',
                        'Extensibility, Flexibility, Portability & Kernel Case Studies (SPIN, Exokernel, seL4)',
                        'https://www.youtube.com/watch?v=EWkQl0n0w5M',
                        25,
                        'high',
                        "### Exam Focus (2026 PYQ — Q2a, Q6a, Q7b)\n- **Q2(a) [10M]:** *Differentiate between extensibility, flexibility and portability.*\n- **Q6(a) [10M]:** *Kernel design for performance & extensibility without compromising protection.*\n- **Q7(b) [5M]:** *Short note on SPIN Kernel.*\n\n### Crisp Definitions\n- **Extensibility:** Ability to add new features/policies safely at runtime (e.g., SPIN extensions written in Modula-3).\n- **Flexibility:** Adapting OS policies to diverse workloads without rewriting the core.\n- **Portability:** Moving the OS across CPU architectures using a thin HAL (Hardware Abstraction Layer).\n\n### Case Studies\n- **SPIN:** Type-safe **Modula-3** extensions run directly inside kernel space → fast + protected.\n- **Exokernel:** Separates **protection** (kernel) from **management** (libOS in user space).\n- **seL4:** Formally verified capability-based microkernel — mathematically proven free of buffer overflows/crashes.",
                        "graph LR\n  K[\"Extensible Kernels\"] --> S[\"SPIN (Type-safe Modula-3)\"]\n  K --> E[\"Exokernel (libOS)\"]\n  K --> L[\"seL4 (Formally Verified)\"]",
                    ],
                    [
                        'Module 2: Multi-Processor & Cache Coherence',
                        'Multi-Processor Architecture & Shared Memory Model',
                        'https://www.youtube.com/watch?v=oazGbhBZvZQ',
                        22,
                        'high',
                        "### Exam Focus (2026 PYQ — Q2b, 10 Marks)\n**Question:** *Draw a neat diagram to illustrate and discuss how memory is shared between processors in multi-processor systems.*\n\n### Key Architectures\n- **SMP (Symmetric Multi-Processing / UMA):** Equal access time to shared RAM via shared system bus.\n- **NUMA (Non-Uniform Memory Access):** Each CPU has local fast memory; remote node memory is slower.\n- **OS Responsibilities:** Scheduling (processor affinity), synchronization (spinlocks/mutexes), IPC, and memory consistency.\n\n### Standard Textbook\n*Silberschatz — Ch. 5 & 6; Patterson & Hennessy — Multi-core chapter.*",
                        "graph TD\n  C1[\"CPU 1 + Cache\"] --> B[\"Shared System Bus / Interconnect\"]\n  C2[\"CPU 2 + Cache\"] --> B\n  C3[\"CPU 3 + Cache\"] --> B\n  B --> M[\"Shared Main Memory\"]",
                    ],
                    [
                        'Module 2: Multi-Processor & Cache Coherence',
                        'Cache Coherence Problem & Memory Consistency',
                        'https://www.youtube.com/watch?v=UVo9mGARkhQ',
                        24,
                        'high',
                        "### Exam Focus (2026 PYQ — Q3a [10M], Q7d [5M])\n- **Q3(a):** *What is the Cache Coherence problem? Which OS/systems handle it and how?*\n- **Q7(d):** *Short note on Memory Consistency.*\n\n### Why It Happens\nJab 2 CPUs ek hi memory variable `X` ko apne-apne private cache me rakhte hain aur CPU 1 `X` update kar de, to CPU 2 ke cache me **stale value** reh jaati hai.\n\n### Solutions\n1. **Snooping Protocols (Bus-based):** Write-invalidate / Write-update (e.g., **MESI**: Modified, Exclusive, Shared, Invalid).\n2. **Directory-Based Protocols (NUMA / Large Scale):** Central directory tracks which caches hold each block.\n3. **Memory Consistency Models:** Strict, Sequential, Release, and Weak consistency define *when* writes become visible globally.",
                        "graph LR\n  M[\"Modified\"] --> S[\"Shared\"]\n  E[\"Exclusive\"] --> M\n  S --> I[\"Invalid\"]\n  I --> E",
                    ],
                    [
                        'Module 3: Network & Distributed Systems',
                        'Distributed System Architectures, RPC & RMI',
                        'https://www.youtube.com/watch?v=pJ6qrCB8pDw',
                        24,
                        'high',
                        "### Exam Focus (2026 PYQ — Q3b [10M], Q7a [5M])\n- **Q3(b):** *Draw neat diagrams and explain types of distributed system architectures.*\n- **Q7(a):** *Short note on RPC.*\n\n### Architecture Types\n1. **Client-Server** (2-tier / 3-tier)\n2. **Peer-to-Peer (P2P)** (structured/unstructured)\n3. **Layered / Microservices**\n4. **Event-Driven / Publish-Subscribe**\n\n### RPC (Remote Procedure Call) Flow\nClient calls local **Client Stub** → Marshalling → Network → **Server Stub** → Unmarshalling → Server Procedure → Response returns.\n**RMI** is the object-oriented version of RPC (e.g., Java RMI).",
                        "graph LR\n  C[\"Client\"] --> CS[\"Client Stub\"] --> N[\"Network\"] --> SS[\"Server Stub\"] --> S[\"Server Procedure\"]",
                    ],
                    [
                        'Module 3: Network & Distributed Systems',
                        'Logical Clocks, Vector Clocks & Distributed Mutual Exclusion',
                        'https://www.youtube.com/watch?v=8rcUs5RutX0',
                        28,
                        'high',
                        "### Exam Focus (2026 PYQ — Q4a [10M], Q6b [10M], Q7f [5M])\n- **Q4(a):** *Logical Clocks and how they help in Distributed Mutual Exclusion.*\n- **Q6(b):** *Algorithm for exchanging clocks to establish global causal order.*\n- **Q7(f):** *Short note on Vector Clocks.*\n\n### Lamport's Logical Clocks\nHappens-before relation (`a -> b`):\n1. Before each event: `LC = LC + 1`.\n2. On send: attach timestamp `t = LC`.\n3. On receive with `t`: `LC = max(LC, t) + 1`.\n\n### Vector Clocks\nArray `V[1..n]` captures **exact causal order** (`a -> b` iff `V(a) < V(b)`), detecting concurrent events too.\n\n### Mutual Exclusion\n**Lamport's / Ricart-Agrawala Algorithm** uses timestamp-ordered REQUEST / REPLY messages so critical section entry is fair and deadlock-free.",
                        "graph LR\n  P1[\"Node 1: send m (t=1)\"] --> P2[\"Node 2: LC = max(LC, 1) + 1\"]\n  P2 --> P3[\"Global Causal Order\"]",
                    ],
                    [
                        'Module 3: Network & Distributed Systems',
                        'Distributed Shared Memory (DSM), DFS & Sun Spring OS',
                        'https://www.youtube.com/watch?v=OrM7nZcxXZU',
                        20,
                        'medium',
                        "### Exam Focus (2026 PYQ — Q4b, 10 Marks)\n**Question:** *Discuss the design challenges in the development of Distributed Shared Memory Systems.*\n\n### Key DSM Design Challenges\n- **Granularity / False Sharing:** Large page sizes cause thrashing when two nodes modify different variables on the same page.\n- **Memory Consistency & Coherence:** Enforcing sequential vs release consistency across network latency.\n- **Fault Tolerance & Recovery:** Handling node crashes without corrupting shared pages.\n- **Scalability:** Managing directory overhead as node count grows.\n- **Case Study:** **Sun Spring OS** (object-oriented distributed OS with doors & subcontracts).",
                        "graph TD\n  D[\"DSM Challenges\"] --> G[\"Granularity & False Sharing\"]\n  D --> C[\"Consistency Model\"]\n  D --> F[\"Fault Tolerance\"]\n  D --> S[\"Latency & Scalability\"]",
                    ],
                    [
                        'Module 4: Virtualization & Cloud Systems',
                        'Hypervisors (Bare Metal vs Hosted) & Virtualization in Cloud (OpenStack)',
                        'https://www.youtube.com/watch?v=FZR0rG3HKIk',
                        22,
                        'high',
                        "### Exam Focus (2026 PYQ — Q5a [10M], Q5b [10M])\n- **Q5(a):** *Differentiate between Bare Metal and Hosted hypervisors.*\n- **Q5(b):** *Role of virtualization in Cloud Computing.*\n\n### Type 1 (Bare Metal) vs Type 2 (Hosted)\n| Feature | Type 1 (Bare Metal) | Type 2 (Hosted) |\n| --- | --- | --- |\n| Runs on | Directly on physical hardware | On top of a Host OS |\n| Performance | High (low overhead) | Lower (double scheduling) |\n| Examples | VMware ESXi, Xen, Hyper-V, KVM | VirtualBox, VMware Workstation |\n| Use Case | Enterprise Data Centers / Cloud | Dev / Testing on laptops |\n\n### OpenStack Components\n**Nova** (Compute), **Neutron** (Networking), **Cinder/Swift** (Storage), **Keystone** (Identity), **Horizon** (Dashboard).",
                        "graph TD\n  subgraph Type1[\"Type 1 Bare Metal\"]\n    H1[\"Hardware\"] --> HY1[\"Hypervisor\"] --> V1[\"VM 1 / VM 2\"]\n  end\n  subgraph Type2[\"Type 2 Hosted\"]\n    H2[\"Hardware\"] --> OS[\"Host OS\"] --> HY2[\"Hypervisor\"] --> V2[\"VM 1 / VM 2\"]\n  end",
                    ],
                    [
                        'Module 5: Large Scale Systems & Big Data',
                        'Clusters, Load Management, DQ Principle, HDFS, MapReduce & CDN',
                        'https://www.youtube.com/watch?v=aReuLtY0YMI',
                        25,
                        'medium',
                        "### Exam Focus (2026 PYQ — Q7c [5M], Q7e [5M])\n- **Q7(c):** *DQ Principle (Data × Queries/sec = constant capacity).*\n- **Q7(e):** *HDFS (Hadoop Distributed File System).*\n\n### Key Concepts\n- **DQ Principle (Eric Brewer):** For a given cluster size, `Data per query × Queries per second` is roughly constant — trade off gracefully under load.\n- **HDFS:** Master-worker (**NameNode** metadata + **DataNode** 128MB blocks, default replication factor **3**) for high-throughput batch reads.\n- **MapReduce:** `Map` (filter/transform key-value pairs) → `Shuffle & Sort` → `Reduce` (aggregate).\n- **CDN (Content Delivery Network):** Edge PoP caches static content geographically close to users to slash latency.",
                        "graph LR\n  F[\"Large File\"] --> NN[\"NameNode (Metadata)\"]\n  F --> DN1[\"DataNode 1 (Block A)\"]\n  F --> DN2[\"DataNode 2 (Replica A)\"]\n  DN1 --> MR[\"Map → Shuffle → Reduce\"]",
                    ],
                ],
            ],

            /* ==================== CSME 102A ==================== */
            [
                'title' => 'CSME 102A — Algorithms & Complexity (M.E. Sem 1)',
                'description' => '3L, 3T | 3 Hours, 100 Marks. Covers Turing Machines, RAM model, NP-Completeness, Cook’s Theorem, Randomized Algorithms, Number Theory/GCD/RSA basics, and Network Flow (Ford-Fulkerson & MPM) — with solved 2026 PYQ numericals.',
                'goal_type' => 'university_exam',
                'level' => 'Advanced',
                'price_inr' => 0,
                'exam_pattern_summary' => [
                    'study_strategy' => '2026 paper is heavily numerical! Practice every solved example: TM trace for a^n b^n, 3-SAT clause split, Monte Carlo error (1/3)^4, Extended Euclidean gcd(210, 45), 17^5 mod 23, Factor 221, and Ford-Fulkerson max flow.',
                    'weightage_breakdown' => [
                        ['unit' => 'Unit 1: Turing Machines & RAM Model', 'percentage' => 20, 'notes' => '2026 PYQ: Q1(a) a^n b^n TM, Q1(b) T(n)=2n^2+3n+4'],
                        ['unit' => 'Unit 2: NP, NP-Hard & NP-Complete', 'percentage' => 20, 'notes' => '2026 PYQ: Q2(a) Reductions, Q2(b) 3-SAT conversion'],
                        ['unit' => 'Unit 3: Randomized Algorithms', 'percentage' => 20, 'notes' => '2026 PYQ: Q3(a) Las Vegas vs Monte Carlo, Q3(b) (1/3)^4'],
                        ['unit' => 'Unit 4: Number Theory & Cryptography', 'percentage' => 20, 'notes' => '2026 PYQ: Q4(a/b) gcd(210,45), Q5(a) 17^5 mod 23, Q5(b) Factor 221'],
                        ['unit' => 'Unit 5: Network Flow (Ford-Fulkerson)', 'percentage' => 20, 'notes' => '2026 PYQ: Q6(a/b), Q7(a/b) Complexity V=5, E=7'],
                    ],
                ],
                'lessons' => [
                    [
                        'Module 1: Models of Computation',
                        'Turing Machines (DTM vs NTM), RAM & Pointer Machines',
                        'https://www.youtube.com/watch?v=dNRDvLACg5Q',
                        26,
                        'high',
                        "### Exam Focus (2026 PYQ — Q1a & Q1b, 20 Marks)\n- **Q1(a):** *Design a Turing Machine for `L = {a^n b^n}` and trace for `aabb`.*\n  - Idea: Replace leftmost `a` with `X`, scan right to first `b`, replace with `Y`, move left back to `X`, repeat. Accept when only `X`s and `Y`s remain.\n  - Trace `aabb`: `aabb` → `Xabb` → `XaYb` → `XXYb` → `XXYY` → **ACCEPT**.\n- **Q1(b):** *For `T(n) = 2n^2 + 3n + 4`, compute at `n = 10`:* `2(100) + 30 + 4 = 234`. Asymptotic complexity: **O(n²)**.\n\n### Textbook\n*Sipser — Introduction to the Theory of Computation, Ch. 3.*",
                        "graph LR\n  Q0[\"q0: a→X,R\"] --> Q1[\"q1: skip a,Y\"]\n  Q1 --> Q2[\"q2: b→Y,L\"]\n  Q2 --> Q0\n  Q0 --> QA[\"q_acc: Accept\"]",
                    ],
                    [
                        'Module 2: Problem Classes & Reductions',
                        'P, NP, NP-Hard, NP-Complete, Cook’s Theorem & 3-SAT',
                        'https://www.youtube.com/watch?v=e2cF8a5aAhE',
                        28,
                        'high',
                        "### Exam Focus (2026 PYQ — Q2a & Q2b, 20 Marks)\n- **P:** Solvable in polynomial time.\n- **NP:** Verifiable in polynomial time.\n- **NP-Hard:** At least as hard as every problem in NP.\n- **NP-Complete:** Both in **NP** and **NP-Hard** (Cook's Theorem proved SAT is NPC).\n\n### Solved Q2(b): Convert `(x1 ∨ x2 ∨ x3 ∨ x4)` to 3-SAT\nIntroduce 1 auxiliary variable `y`:\n`(x1 ∨ x2 ∨ y) ∧ (¬y ∨ x3 ∨ x4)` → **2 clauses** obtained!",
                        "graph TD\n  NP[\"NP\"] --> NPC[\"NP-Complete (SAT, 3-SAT, Clique)\"]\n  NPH[\"NP-Hard\"] --> NPC\n  NP --> P[\"P (Sorting, Shortest Path)\"]",
                    ],
                    [
                        'Module 3: Randomized Algorithms',
                        'Las Vegas vs Monte Carlo, Min-Cut & Randomized 2-SAT',
                        'https://www.youtube.com/watch?v=0S7zL1N4b5Q',
                        22,
                        'high',
                        "### Exam Focus (2026 PYQ — Q3a & Q3b, 20 Marks)\n- **Las Vegas:** Always produces the **correct** answer; running time is random (e.g., Randomized QuickSort).\n- **Monte Carlo:** Always runs in bounded time; answer may be wrong with small probability (e.g., Miller-Rabin, Karger's Min-Cut).\n\n### Solved Q3(b)\nError probability per trial = `1/3`.\nAfter `4` independent trials:\n`P(all 4 fail) = (1/3)^4 = 1/81 ≈ 0.0123 (1.23%)`.",
                        "graph LR\n  R[\"Randomized Algos\"] --> LV[\"Las Vegas (Always Correct)\"]\n  R --> MC[\"Monte Carlo (Fast, Small Error)\"]",
                    ],
                    [
                        'Module 4: Number Theory Algorithms',
                        'Euclidean, Extended Euclidean, Modular Arithmetic & Factoring',
                        'https://www.youtube.com/watch?v=cOwyHTiW4Gs',
                        30,
                        'high',
                        "### Exam Focus (2026 PYQ — Q4 & Q5, 40 Marks!)\n- **Q4(a) `gcd(210, 45)`:**\n  - `210 = 4×45 + 30`\n  - `45 = 1×30 + 15`\n  - `30 = 2×15 + 0` → **`gcd = 15`**.\n- **Q4(b) Extended Euclidean (`210x + 45y = 15`):**\n  - `15 = 45 - 30 = 45 - (210 - 4×45) = -1×210 + 5×45`\n  - **`x = -1, y = 5`** (Check: `-210 + 225 = 15` ✅).\n- **Q5(a) `17^5 mod 23`:**\n  - `17^2 = 289 ≡ 13 (mod 23)`\n  - `17^4 ≡ 169 ≡ 8 (mod 23)`\n  - `17^5 ≡ 8×17 = 136 ≡ 21 (mod 23)` ✅.\n- **Q5(b) Factor `221`:** `221 = 13 × 17`.",
                        "graph LR\n  A[\"gcd(210,45)\"] --> B[\"gcd(45,30)\"] --> C[\"gcd(30,15)\"] --> D[\"15\"]",
                    ],
                    [
                        'Module 5: Network Flow Problems',
                        'Ford-Fulkerson Algorithm, Max-Flow Min-Cut & MPM Algorithm',
                        'https://www.youtube.com/watch?v=Tl90tNtKvxs',
                        28,
                        'high',
                        "### Exam Focus (2026 PYQ — Q6 & Q7, 30 Marks)\n- **Ford-Fulkerson:** Repeatedly find augmenting paths from source `S` to sink `T` in the residual graph and push bottleneck capacity until none remain.\n- **Max-Flow Min-Cut Theorem:** Maximum flow equals the minimum capacity of any `S-T` cut.\n- **Complexity (Q7b):** `O(E × |f*|)` (with Edmonds-Karp BFS: `O(V·E²)`; for `V=5, E=7`: `5 × 49 = 245` operations).\n- *Note on Q6(b) scan:* Capacities `S→A` and `S→B` were illegible in the scanned PDF; `A→T = 5`, `B→T = 3`, so upper bound on max flow is `5 + 3 = 8`.",
                        "graph LR\n  S[\"S\"] -->|\"c(S,A)\"| A[\"A\"] -->|\"5\"| T[\"T\"]\n  S -->|\"c(S,B)\"| B[\"B\"] -->|\"3\"| T",
                    ],
                ],
            ],

            /* ==================== CSME 103A ==================== */
            [
                'title' => 'CSME 103A — Advanced Computer Networks (M.E. Sem 1)',
                'description' => '3L, 3T | 3 Hours, 100 Marks. Covers Flow & Congestion Control (TCP, ATM ABR, Decbit), QoS (IntServ/DiffServ), Packet Classifiers & Scheduling, SNMP/CMIP, Multicast (IGMP, PIM, DVMRP), and Mobile IP — with 2026 PYQ numericals.',
                'goal_type' => 'university_exam',
                'level' => 'Advanced',
                'price_inr' => 0,
                'exam_pattern_summary' => [
                    'study_strategy' => 'Focus heavily on Idle RQ link utilization numerical, DiffServ vs IntServ, ATM ABR/VBR/UBR/CBR comparison, SNMP vs CMIP, PIM/IGMP multicast, and Mobile IP.',
                    'weightage_breakdown' => [
                        ['unit' => 'Unit 1: Flow, Congestion Control & QoS', 'percentage' => 45, 'notes' => '2026 PYQ: Q1(a/b), Q2(a/b), Q3(a/b), Q4(b)'],
                        ['unit' => 'Unit 2: Packet Classifiers & Scheduling', 'percentage' => 20, 'notes' => '2026 PYQ: Q4(a), Q7(i) Packet Classifiers'],
                        ['unit' => 'Unit 3: Network Mgmt, Multicast & Mobile IP', 'percentage' => 35, 'notes' => '2026 PYQ: Q5(a/b), Q6(a/b), Q7(ii,v)'],
                    ],
                ],
                'lessons' => [
                    [
                        'Module 1: Flow, Congestion Control & QoS',
                        'HDLC, Window vs Rate-Based Flow Control & Idle RQ Numerical',
                        'https://www.youtube.com/watch?v=E5bSumTAHZE',
                        26,
                        'high',
                        "### Exam Focus (2026 PYQ — Q1a, Q1b, Q2a)\n### Solved Q2(a): Idle RQ Link Utilization\nGiven: `L = 1000 bits`, `R = 1 kbps = 1000 bps`, `v = 2×10^8 m/s`.\nTransmission time: `T_t = L/R = 1000/1000 = 1 s`.\nFormula: `U = 1 / (1 + 2a)` where `a = T_p / T_t`.\n- **(i) 1 km twisted pair:** `T_p = 1000 / (2×10^8) = 5×10^-6 s` → `U ≈ 99.999%`.\n- **(ii) 50,000 km satellite:** `T_p = 5×10^7 / (2×10^8) = 0.25 s` → `a = 0.25` → `U = 1 / (1 + 0.5) = 66.67%` ✅.",
                        "graph LR\n  FC[\"Flow Control\"] --> W[\"Window-Based (TCP / HDLC)\"]\n  FC --> R[\"Rate-Based (ATM ABR)\"]",
                    ],
                    [
                        'Module 1: Flow, Congestion Control & QoS',
                        'TCP Congestion Control, ATM ABR/VBR/UBR/CBR & IntServ/DiffServ QoS',
                        'https://www.youtube.com/watch?v=8p7l1G0T4f0',
                        28,
                        'high',
                        "### Exam Focus (2026 PYQ — Q2b, Q3a, Q3b, Q4b)\n- **TCP Congestion Control:** Slow Start → Congestion Avoidance → Fast Retransmit → Fast Recovery.\n- **ATM Services:** **CBR** (constant bit rate, voice), **VBR** (variable, video), **ABR** (available w/ RM cell feedback), **UBR** (best effort).\n- **DiffServ:** Per-hop behaviors (PHB) using **DSCP** bits in IP header (EF, AF, BE) — far more scalable than per-flow **IntServ/RSVP**.",
                        "graph LR\n  Q[\"Internet QoS\"] --> IS[\"IntServ (RSVP, per-flow)\"]\n  Q --> DS[\"DiffServ (DSCP, scalable PHB)\"]",
                    ],
                    [
                        'Module 2: Packet Classifiers & Scheduling',
                        'Flow Identification, Packet Classifiers & Link Scheduling Policies',
                        'https://www.youtube.com/watch?v=4rV0F9vB1wM',
                        20,
                        'medium',
                        "### Exam Focus (2026 PYQ — Q4a [10M], Q7(i) [7M])\n- **Packet Classifiers:** Match 5-tuple (`Src IP, Dst IP, Src Port, Dst Port, Protocol`) using TCAM/trie filters.\n- **Scheduling Policies:** FIFO, Priority Queuing (PQ), Weighted Fair Queuing (**WFQ**), Deficit Round Robin (**DRR**) — **WFQ** is preferred for fairness + QoS guarantees.",
                        "graph LR\n  P[\"Incoming Packet\"] --> C[\"Classifier (5-Tuple)\"] --> Q[\"WFQ / PQ Scheduler\"] --> O[\"Output Link\"]",
                    ],
                    [
                        'Module 3: Network Mgmt, Multicast & Mobile IP',
                        'SNMP vs CMIP, Multicast (IGMP, PIM, DVMRP) & Mobile IP',
                        'https://www.youtube.com/watch?v=7M_kS0w0xI8',
                        26,
                        'high',
                        "### Exam Focus (2026 PYQ — Q5a, Q5b, Q6a, Q6b, Q7)\n- **SNMP vs CMIP:** SNMP runs over **UDP** (lightweight, widely deployed); CMIP uses **OSI** stack (more powerful, complex, object-oriented).\n- **IGMP:** Host-to-router multicast group membership protocol.\n- **PIM (Protocol Independent Multicast):** Builds multicast trees using any unicast routing protocol (**Dense Mode** vs **Sparse Mode** with Rendezvous Point).\n- **Mobile IP:** Uses **Home Agent (HA)**, **Foreign Agent (FA)**, and **Care-of Address (CoA)** via tunneling so TCP connections stay alive while moving.",
                        "graph LR\n  CN[\"Sender\"] --> HA[\"Home Agent\"] -->|\"Tunnel\"| FA[\"Foreign Agent\"] --> MN[\"Mobile Node\"]",
                    ],
                ],
            ],

            /* ==================== CSME 104A ==================== */
            [
                'title' => 'CSME 104A — Machine Learning (M.E. Sem 1)',
                'description' => '3L, 3T | 3 Hours, 100 Marks. Covers Hypothesis Space, Regression, Covariance/Correlation, k-NN, Bayes Theorem, Decision Trees, SVMs, XOR, Perceptron/Backprop, HMM, GMM, K-Means & Ensembles — with solved 2026 numericals.',
                'goal_type' => 'university_exam',
                'level' => 'Intermediate',
                'price_inr' => 0,
                'exam_pattern_summary' => [
                    'study_strategy' => 'Solve all 3 classic numericals before the exam: Covariance/Correlation (X=1..5, Y=squares), Bayes Volleyball problem, and Single-Layer Perceptron AND gate (2 iterations). Also revise SVM margin math, XOR non-linearity, HMM & GMM vs K-Means.',
                    'weightage_breakdown' => [
                        ['unit' => 'Unit 1: ML Basics, Metrics & Hypothesis Space', 'percentage' => 15, 'notes' => '2026 PYQ: Q1(a/b), Q3(b) Evaluation Metrics'],
                        ['unit' => 'Unit 2: Statistical Learning, Bayes & k-NN', 'percentage' => 25, 'notes' => '2026 PYQ: Q2(a/b), Q3(a), Q4(a) Volleyball Bayes'],
                        ['unit' => 'Unit 3: Decision Trees, SVMs & Ensembles', 'percentage' => 20, 'notes' => '2026 PYQ: Q4(b), Q5(a), Q8(b)'],
                        ['unit' => 'Unit 4: Perceptron, Backprop & Optimizers', 'percentage' => 20, 'notes' => '2026 PYQ: Q5(b) XOR, Q6(a) AND Perceptron, Q8(c/d)'],
                        ['unit' => 'Unit 5: Clustering, HMM, GMM & Deep Learning', 'percentage' => 20, 'notes' => '2026 PYQ: Q6(b), Q7(a) HMM, Q7(b) GMM, Q8(e)'],
                    ],
                ],
                'lessons' => [
                    [
                        'Module 1: Foundations & Evaluation Metrics',
                        'Learning Tasks, Hypothesis Space & Confusion Matrix Metrics',
                        'https://www.youtube.com/watch?v=Gv9_4yMHFhI',
                        22,
                        'high',
                        "### Exam Focus (2026 PYQ — Q1a, Q1b, Q3b)\n- **Inductive Bias:** Assumptions a learner uses to generalize beyond training data (an unbiased learner cannot generalize).\n- **Supervised / Unsupervised / Semi-supervised** comparison.\n- **Metrics:** `Accuracy = (TP+TN)/Total`, `Precision = TP/(TP+FP)`, `Recall = TP/(TP+FN)`, `F1 = 2·P·R/(P+R)`.",
                        "graph LR\n  ML[\"Machine Learning\"] --> S[\"Supervised (Labeled)\"]\n  ML --> U[\"Unsupervised (Unlabeled)\"]\n  ML --> SS[\"Semi-Supervised (Mixed)\"]",
                    ],
                    [
                        'Module 2: Statistical Learning & Bayes',
                        'Covariance, Correlation, Bayes Volleyball Numerical & Weighted k-NN',
                        'https://www.youtube.com/watch?v=HZGCoVF3YvM',
                        28,
                        'high',
                        "### Solved Q2(b): `X = {1,2,3,4,5}`, `Y = {1,4,9,16,25}`\n- `mean(X) = 3`, `mean(Y) = 11`\n- `Σ(x_i - 3)(y_i - 11) = (-2)(-10)+(-1)(-7)+(0)(-2)+(1)(5)+(2)(14) = 20+7+0+5+28 = 60`\n- Sample Covariance `Cov(X,Y) = 60 / 4 = 15` (Population: `60/5 = 12`).\n- `r = Cov(X,Y) / (σ_X · σ_Y) = 12 / (√2 · √74.8) ≈ 0.981` ✅ (strong positive correlation).\n\n### Solved Q4(a): Bayes Volleyball Problem\nGiven: `P(S)=0.4`, `P(V)=0.9`, `P(S|V)=0.2`.\nBy Bayes' Theorem:\n`P(V|S) = [P(S|V)·P(V)] / P(S) = (0.2 × 0.9) / 0.4 = 0.18 / 0.4 = 0.45 (45%)` ✅.",
                        "graph LR\n  P[\"P(V|S)\"] --> N[\"P(S|V) × P(V) / P(S) = 45%\"]",
                    ],
                    [
                        'Module 3: Decision Trees, SVMs & Ensembles',
                        'Decision Trees, SVM Margin Maximization & Bagging/Boosting',
                        'https://www.youtube.com/watch?v=efR1C6CvhmE',
                        28,
                        'high',
                        "### Exam Focus (2026 PYQ — Q4b, Q5a, Q8b)\n- **Decision Trees:** Split using **Information Gain (Entropy)**, **Gini Impurity** (classification), or **MSE variance reduction** (regression).\n- **SVM:** Maximize margin `2 / ||w||` subject to `y_i(w·x_i + b) ≥ 1`. Non-linear data handled via **Kernel Trick** (RBF, Polynomial).\n- **Ensembles:** **Bagging** (parallel, reduces variance — Random Forest) vs **Boosting** (sequential, reduces bias — AdaBoost, XGBoost).",
                        "graph LR\n  T[\"Tree & Margin Models\"] --> DT[\"Decision Tree (Gini / IG)\"]\n  T --> SVM[\"SVM (Max Margin + Kernel)\"]\n  T --> E[\"Bagging & Boosting\"]",
                    ],
                    [
                        'Module 4: Neural Networks & Optimization',
                        'Perceptron AND Gate Numerical, XOR Problem & Gradient Descent',
                        'https://www.youtube.com/watch?v=aircAruvnKk',
                        26,
                        'high',
                        "### Exam Focus (2026 PYQ — Q5b, Q6a, Q8c, Q8d)\n- **Q5(b) Why XOR is NOT linearly separable:** Opposite corners `(0,1),(1,0) → 1` and `(0,0),(1,1) → 0` cannot be separated by a single straight line. **Fix:** Add a hidden layer (MLP).\n- **Q6(a) Single-Layer Perceptron Rule:**\n  - `net = w1·x1 + w2·x2 + b`, step activation `>=0 → 1 else 0`.\n  - Initial: `w1=0.5, w2=1.0, α=0.2, b=0.4`.\n  - Row `(0,0) → target 0`: `net = 0.4 ≥ 0 → y=1` (error `-1`). Update: `b = 0.4 + 0.2(-1) = 0.2`.\n  - Row `(0,1) → target 0`: `net = 1.2 → y=1` (error `-1`). Update: `w2 = 1.0 - 0.2 = 0.8`, `b = 0.0`.\n- **Bonus (B.E. 2025 Q5b):** Compare **SGD, AdaGrad, RMSProp, and Adam** (adaptive momentum + per-parameter scaling).",
                        "graph LR\n  X1[\"x1 (w1)\"] --> SUM[\"Σ + b\"] --> ACT[\"Step f(net)\"] --> Y[\"Output\"]\n  X2[\"x2 (w2)\"] --> SUM",
                    ],
                    [
                        'Module 5: Unsupervised Learning & Deep Learning',
                        'K-Means, EM Algorithm, GMM & Hidden Markov Models (HMM)',
                        'https://www.youtube.com/watch?v=RWkHJnFj5rY',
                        26,
                        'high',
                        "### Exam Focus (2026 PYQ — Q6b, Q7a, Q7b, Q8e)\n- **HMM (Speech Recognition):** States, Observations, Transition matrix (`A`), Emission matrix (`B`), Initial probabilities (`π`). Solved via **Forward, Viterbi, Baum-Welch** algorithms.\n- **GMM vs K-Means:** K-Means does **hard** spherical assignments; **GMM** does **soft probabilistic** assignments using elliptical Gaussians estimated via **EM (E-step: responsibilities, M-step: update μ, Σ, π)**.",
                        "graph LR\n  EM[\"EM Loop\"] --> E[\"E-Step: Compute Probabilities\"] --> M[\"M-Step: Update μ, Σ, π\"] --> EM",
                    ],
                ],
            ],
        ];

        foreach ($coursesData as $data) {
            $course = Course::updateOrCreate(
                ['user_id' => $instructor->id, 'title' => $data['title']],
                [
                    'description' => $data['description'],
                    'goal_type' => $data['goal_type'],
                    'level' => $data['level'],
                    'price_inr' => $data['price_inr'],
                    'is_official' => true,
                    'visibility' => Course::VISIBILITY_PUBLIC,
                    'exam_pattern_summary' => $data['exam_pattern_summary'],
                ]
            );

            foreach ($data['lessons'] as $idx => [$unit, $title, $videoUrl, $duration, $priority, $lessonContent, $mermaid]) {
                SyllabusTopic::updateOrCreate(
                    ['course_id' => $course->id, 'topic_title' => $title],
                    [
                        'unit_name' => $unit,
                        'video_url' => $videoUrl,
                        'duration_minutes' => $duration,
                        'priority' => $priority,
                        'order_index' => $idx + 1,
                        'lesson_content' => $lessonContent,
                        'mermaid_diagram' => $mermaid,
                    ]
                );
            }
        }
    }
}
/* END: MESem1CoursesSeeder */
