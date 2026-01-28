//esse arquivo responsavel pelo funcioanmento total da logica do chatbot nem de longe e o ideal uasr o JS para 
//fazer isso sem suar nenhuma forma de proteção para a chave e eu sei disso o unico motivo ser feito assim foi 
//puramente por questoes de tempo o ideal e usar node ou python aqui (e eu usaria se o projeto ja não tive-se sido ja entreque)
//desculpa italo kkkkkkkk

// Variáveis globais
let chatHistory = [];
const API_KEY = "-----------------------------";//a cahve da API do grok aqui 

// Inicialização quando o documento estiver carregado
document.addEventListener('DOMContentLoaded', function() {
    initializeChatbot();
    updateMessageTime();
});

function initializeChatbot() {
    const userInput = document.getElementById('user-input');
    const sendBtn = document.getElementById('send-btn');
    const micBtn = document.getElementById('mic-btn');
    const quickBtns = document.querySelectorAll('.quick-btn');
    
    // Event listeners
    sendBtn.addEventListener('click', sendMessage);
    micBtn.addEventListener('click', toggleVoiceInput);
    
    userInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
    
    // Botões de perguntas rápidas
    quickBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const question = this.getAttribute('data-question');
            userInput.value = question;
            sendMessage();
        });
    });
}

async function sendMessage() {
    const userInput = document.getElementById('user-input');
    const message = userInput.value.trim();
    
    if (!message) return;
    
    // Adicionar mensagem do usuário ao chat
    addMessageToChat(message, 'user');
    userInput.value = '';
    
    // Mostrar indicador de digitando
    showTypingIndicator();
    
    try {
        // Chamar a API
        const response = await reqApi(message);
        
        hideTypingIndicator();
        
        if (response && response.content) {
            addMessageToChat(response.content, 'bot');
        } else {
            throw new Error('Resposta inválida da API');
        }
    } catch (error) {
        console.error('Erro:', error);
        hideTypingIndicator();
        addMessageToChat('Desculpe, estou com problemas técnicos no momento. Por favor, tente novamente mais tarde.', 'bot');
        
        // Mostrar erro de API
        const apiStatus = document.getElementById('api-status');
        apiStatus.textContent = 'Erro de conexão com o serviço';
        apiStatus.style.display = 'block';
    }
}

async function reqApi(msg) {
    try {
        // Adicionar contexto ao chatbot
        const context = "Você é um assistente virtual da powerION, uma empresa de distribuição de energia. " +
                       "Responda de forma útil e amigável sobre questões relacionadas a quedas de energia, " +
                       "previsões de retorno, reportar problemas e informações sobre serviços de energia. " +
                       "Responda de maneira simples a qual qualquer um possa intender (ate aqueles sem educação) " +
                       "Caso a resposta seja muito grande resuma"
                       "pelo telefone 0000-000-0000. Mantenha as respostas claras e objetivas.";
        
        const response = await fetch("https://api.groq.com/openai/v1/chat/completions", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Authorization": `Bearer ${API_KEY}`
            },
            body: JSON.stringify({
                messages: [
                    { role: "system", content: context },
                    { role: "user", content: msg }
                ],
                model: "openai/gpt-oss-20b",
                temperature: 0.7,
                max_completion_tokens: 1024,
                top_p: 1,
                stream: false,
                reasoning_effort: "medium",
            })
        });

        if (!response.ok) {
            throw new Error(`Erro na API: ${response.status}`);
        }

        const data = await response.json();
        return data.choices[0].message;
    } catch (error) {
        console.error('Erro na requisição da API:', error);
        throw error;
    }
}

function addMessageToChat(message, sender) {
    const chatMessages = document.getElementById('chat-messages');
    const messageDiv = document.createElement('div');
    messageDiv.classList.add('message', `${sender}-message`);
    
    const messageContent = document.createElement('div');
    messageContent.classList.add('message-content');
    
    const messageParagraph = document.createElement('p');
    messageParagraph.textContent = message;
    
    const messageTime = document.createElement('div');
    messageTime.classList.add('message-time');
    messageTime.textContent = getCurrentTime();
    
    messageContent.appendChild(messageParagraph);
    messageDiv.appendChild(messageContent);
    messageDiv.appendChild(messageTime);
    
    // Inserir antes do indicador de digitação e dos botões rápidos
    const typingIndicator = document.getElementById('typing-indicator');
    const quickQuestions = document.querySelector('.quick-questions');
    chatMessages.insertBefore(messageDiv, typingIndicator);
    
    // Rolar para a última mensagem
    chatMessages.scrollTop = chatMessages.scrollHeight;
    
    // Adicionar ao histórico
    chatHistory.push({
        sender: sender,
        message: message,
        time: getCurrentTime()
    });
}

function showTypingIndicator() {
    const typingIndicator = document.getElementById('typing-indicator');
    typingIndicator.style.display = 'flex';
    
    // Rolar para o indicador de digitação
    const chatMessages = document.getElementById('chat-messages');
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function hideTypingIndicator() {
    const typingIndicator = document.getElementById('typing-indicator');
    typingIndicator.style.display = 'none';
}

function toggleVoiceInput() {
    const micBtn = document.getElementById('mic-btn');
    if (!('webkitSpeechRecognition' in window)) {
        addMessageToChat('Seu navegador não suporta reconhecimento de voz.', 'bot');
        return;
    }
    
    if (micBtn.classList.contains('recording')) {
        // Parar gravação
        micBtn.classList.remove('recording');
        // Lógica para parar reconhecimento de voz viria aqui
        addMessageToChat('Recurso de voz em desenvolvimento.', 'bot');
    } else {
        // Iniciar gravação
        micBtn.classList.add('recording');
        addMessageToChat('Recurso de voz em desenvolvimento. Por favor, digite sua mensagem.', 'bot');
    }
}

function getCurrentTime() {
    const now = new Date();
    return now.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
}

function updateMessageTime() {
    const initialMessageTime = document.getElementById('initial-message-time');
    if (initialMessageTime) {
        initialMessageTime.textContent = getCurrentTime();
    }

}
