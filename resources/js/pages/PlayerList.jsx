import React, { useEffect, useState } from 'react';
import api from '../services/api';
import { Link } from 'react-router-dom';

export default function PlayerList() {
    const [players, setPlayers] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        api.get('/players')
            .then(response => {
                setPlayers(response.data);
                setLoading(false);
            })
            .catch(error => {
                console.error(error);
                setLoading(false);
            });
    }, []);

    if (loading) return <div>Loading players...</div>;

    return (
        <div>
            <h1 className="text-2xl font-semibold text-gray-900 mb-6">Players</h1>
            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                {players.map((player) => (
                    <div key={player.id} className="relative rounded-lg border border-gray-300 bg-white px-6 py-5 shadow-sm flex items-center space-x-3 hover:border-gray-400 focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                        <div className="flex-shrink-0">
                            <img className="h-10 w-10 rounded-full" src={player.avatar_url || 'https://via.placeholder.com/40'} alt="" />
                        </div>
                        <div className="flex-1 min-w-0">
                            <Link to={`/players/${player.id}`} className="focus:outline-none">
                                <span className="absolute inset-0" aria-hidden="true" />
                                <p className="text-sm font-medium text-gray-900">{player.username}</p>
                                <p className="text-sm text-gray-500 truncate">Level {player.level}</p>
                            </Link>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}
