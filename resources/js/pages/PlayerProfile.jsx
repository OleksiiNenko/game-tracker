import React, { useEffect, useState } from 'react';
import api from '../services/api';
import { useParams } from 'react-router-dom';

export default function PlayerProfile() {
    let { id } = useParams();
    const [player, setPlayer] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        api.get(`/players/${id}`)
            .then(response => {
                setPlayer(response.data);
                setLoading(false);
            })
            .catch(error => {
                console.error(error);
                setLoading(false);
            });
    }, [id]);

    if (loading) return <div>Loading profile...</div>;
    if (!player) return <div>Player not found</div>;

    return (
        <div>
            <div className="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                <div className="px-4 py-5 sm:px-6 flex items-center">
                    <img className="h-16 w-16 rounded-full mr-4" src={player.avatar_url || 'https://via.placeholder.com/64'} alt="" />
                    <div>
                        <h3 className="text-lg leading-6 font-medium text-gray-900">{player.username}</h3>
                        <p className="mt-1 max-w-2xl text-sm text-gray-500">Level {player.level} • XP {player.experience}</p>
                    </div>
                </div>
            </div>

            <h2 className="text-lg leading-6 font-medium text-gray-900 mb-4">Match History</h2>
            <div className="bg-white shadow overflow-hidden sm:rounded-md">
                <ul className="divide-y divide-gray-200">
                    {player.matches && player.matches.map((match) => (
                        <li key={match.id}>
                            <div className="px-4 py-4 sm:px-6">
                                <div className="flex items-center justify-between">
                                    <p className="text-sm font-medium text-indigo-600 truncate">
                                        Server: {match.server_name}
                                    </p>
                                    <div className="ml-2 flex-shrink-0 flex">
                                        <p className={`px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${match.pivot.is_winner ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`}>
                                            {match.pivot.is_winner ? 'Victory' : 'Defeat'}
                                        </p>
                                    </div>
                                </div>
                                <div className="mt-2 sm:flex sm:justify-between">
                                    <div className="sm:flex">
                                        <p className="flex items-center text-sm text-gray-500">
                                            Map: {match.map}
                                        </p>
                                        <p className="mt-2 flex items-center text-sm text-gray-500 sm:mt-0 sm:ml-6">
                                            Score: {match.pivot.score}
                                        </p>
                                        <p className="mt-2 flex items-center text-sm text-gray-500 sm:mt-0 sm:ml-6">
                                            Team: {match.pivot.team}
                                        </p>
                                    </div>
                                    <div className="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                        <p>
                                            {new Date(match.started_at).toLocaleDateString()}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </li>
                    ))}
                    {(!player.matches || player.matches.length === 0) && (
                        <li className="px-4 py-4 sm:px-6 text-sm text-gray-500">No matches found.</li>
                    )}
                </ul>
            </div>
        </div>
    );
}
